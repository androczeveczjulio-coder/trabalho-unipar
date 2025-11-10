document.addEventListener('DOMContentLoaded', function(){
  const nascimento = document.getElementById('nascimento');
  const idadeInput = document.getElementById('idade');

  function calcularIdade(dataStr){
    if(!dataStr) return '';
    const hoje = new Date();
    const nasc = new Date(dataStr);
    let anos = hoje.getFullYear() - nasc.getFullYear();
    const m = hoje.getMonth() - nasc.getMonth();
    if (m < 0 || (m === 0 && hoje.getDate() < nasc.getDate())) {
      anos--;
    }
    return anos;
  }

  nascimento?.addEventListener('change', function(){
    const val = calcularIdade(this.value);
    idadeInput.value = (val !== '') ? val : '';
  });

  const addExpBtn = document.getElementById('addExperience');
  const experiencias = document.getElementById('experiencias');

  addExpBtn?.addEventListener('click', function(){
    const wrapper = document.createElement('div');
    wrapper.className = 'experience-item mb-2';
    wrapper.innerHTML = `
      <input name="experiencia_empresa[]" class="form-control mb-1" placeholder="Empresa">
      <input name="experiencia_cargo[]" class="form-control mb-1" placeholder="Cargo">
      <input name="experiencia_periodo[]" class="form-control mb-1" placeholder="Período (ex: Jan 2020 - Atual)">
      <textarea name="experiencia_desc[]" class="form-control mb-3" placeholder="Descrição (responsabilidades)"></textarea>
      <button type="button" class="btn btn-sm btn-danger remove-exp mb-3">Remover</button>
    `;
    experiencias.appendChild(wrapper);

    wrapper.querySelector('.remove-exp').addEventListener('click', function(){
      wrapper.remove();
    });
  });

  const addRefBtn = document.getElementById('addRef');
  const referencias = document.getElementById('referencias');

  addRefBtn?.addEventListener('click', function(){
    const wrapper = document.createElement('div');
    wrapper.className = 'ref-item mb-2';
    wrapper.innerHTML = `
      <input name="ref_nome[]" class="form-control mb-1" placeholder="Nome da referência">
      <input name="ref_contato[]" class="form-control mb-1" placeholder="Contato (email/telefone)">
      <button type="button" class="btn btn-sm btn-danger remove-ref mb-3">Remover</button>
    `;
    referencias.appendChild(wrapper);
    wrapper.querySelector('.remove-ref').addEventListener('click', function(){
      wrapper.remove();
    });
  });
});
