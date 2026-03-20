<?php

namespace App\Form\Extension;

use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Sylius\Bundle\AdminBundle\Form\Type\ProductVariantType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;

use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormError;
use RuntimeException;

class ProductVariantTypeExtension extends AbstractTypeExtension
{
    public function __construct(private readonly string $projectDir) {}

    public static function getExtendedTypes(): iterable
    {
        return [ProductVariantType::class];
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('model3dFile', FileType::class, [
                'label' => 'Upload modelu 3D (GLB/GLTF)',
                'required' => false,
                'mapped' => false,
                'constraints' => [
                    new File([
                        'mimeTypes' => [
                            'model/gltf+json', 'model/gltf+xml', 'model/gltf',
                            'model/gltf-binary', 'application/octet-stream'
                        ],
                        'mimeTypesMessage' => 'Dozwolone są tylko pliki GLB lub GLTF.',
                    ])
                ],
            ])
            ->add('removeModel3d', HiddenType::class, [
                'mapped' => false,
                'required' => false,
            ])
            ->addEventListener(FormEvents::POST_SUBMIT, function (FormEvent $event) {
                $form    = $event->getForm();
                $variant = $event->getData();

                /** @var bool|string $remove */
                $remove = $form->has('removeModel3d') ? $form->get('removeModel3d')->getData() : false;

                if ($remove && $variant->getModel3dPath()) {
                    $absolutePath = $this->projectDir . '/public' . $variant->getModel3dPath();
                    if (file_exists($absolutePath)) {
                        @unlink($absolutePath);
                    }
                    $variant->setModel3dPath(null);
                }

                /** @var UploadedFile|null $file */
                $file = $form->get('model3dFile')->getData();
                if ($file !== null) {
                    if ($file instanceof UploadedFile) {
                        $destination = $this->projectDir . '/public/media/models';
                        if (!is_dir($destination)
                            && !mkdir($destination, 0777, true)
                            && !is_dir($destination)) {
                            throw new RuntimeException(
                                sprintf('Nie mogę utworzyć katalogu "%s"', $destination)
                            );
                        }

                        $variantCode = $variant->getCode();
                        $extension = $file->guessExtension() ?: $file->getClientOriginalExtension();
                        $filename = 'variant_' . $variantCode . '.' . $extension;
                        $file->move($destination, $filename);
                        $variant->setModel3dPath('/media/models/' . $filename);
                    }
                }
            });
    }
}
