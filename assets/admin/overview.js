if (document.getElementById('viewer')) {
  const viewer = document.getElementById('viewer');
  const exportBtn = document.getElementById("exportBtn");
  const saveBtn = document.getElementById("saveBtn");
  const placeholder = document.getElementById("placeholder");
  const variantPanel = document.getElementById("variantPanel");
  const variantList = document.getElementById("variantList");
  const productLinks = document.querySelectorAll('#productList a');

  // Funkcja do eksportu modelu
  async function exportGLB() {
    const glTF = await viewer.exportScene();
    const file = new File([glTF], "export.glb");
    const link = document.createElement("a");
    link.download = file.name;
    link.href = URL.createObjectURL(file);
    link.click();
  }
  window.exportGLB = exportGLB;

  // Obsługa wyboru produktu
  productLinks.forEach(link => {
    link.addEventListener('click', (e) => {
      e.preventDefault();
      
      // UI: Aktywny produkt
      productLinks.forEach(a => a.closest('.product-item').classList.remove('active', 'bg-primary-subtle'));
      link.closest('.product-item').classList.add('active', 'bg-primary-subtle');

      const mainModelUrl = link.getAttribute('data-model');
      const code = link.getAttribute('data-code');
      const variants = JSON.parse(link.getAttribute('data-variants') || '[]');

      // Reset Viewera
      viewer.removeAttribute('src');
      placeholder.style.display = 'none';
      exportBtn.classList.add('d-none');

      // Załaduj główny model produktu (lub fallback)
      const initialModel = mainModelUrl || (variants.length > 0 ? variants[0].model : '');
      if (initialModel) {
        viewer.setAttribute('src', initialModel + '?t=' + Date.now());
        exportBtn.classList.remove('d-none');
      }

      // Renderuj listę wariantów
      variantList.innerHTML = '';
      if (variants.length > 0) {
        variantPanel.classList.remove('d-none');
        variants.forEach(v => {
          const btn = document.createElement('button');
          btn.className = 'btn btn-sm btn-outline-secondary d-flex flex-column align-items-start p-2';
          btn.style.minWidth = '120px';
          
          const label = v.options || v.code;
          btn.innerHTML = `
            <span class="fw-bold">${label}</span>
            <span class="small text-muted">${v.code}</span>
            ${v.model ? '<span class="badge bg-success mt-1">Model 3D</span>' : '<span class="badge bg-light text-dark mt-1">Brak modelu</span>'}
          `;

          btn.onclick = () => {
            // UI: Aktywny wariant
            variantList.querySelectorAll('button').forEach(b => b.classList.replace('btn-secondary', 'btn-outline-secondary'));
            btn.classList.replace('btn-outline-secondary', 'btn-secondary');

            // Logika: model wariantu lub produktowy
            const modelToLoad = v.model || mainModelUrl;
            if (modelToLoad) {
              viewer.setAttribute('src', modelToLoad + '?t=' + Date.now());
              exportBtn.classList.remove('d-none');
            } else {
              viewer.removeAttribute('src');
              exportBtn.classList.add('d-none');
            }
          };
          variantList.appendChild(btn);
        });
        
        // Aktywuj pierwszy wariant wizualnie jeśli to on się załadował
        if (variantList.firstChild) variantList.firstChild.click();
      } else {
        variantPanel.classList.add('d-none');
      }
    });
  });
}
