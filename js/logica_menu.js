      const menuToggle = document.getElementById('menu-toggle');
      const sidebar = document.getElementById('sidebar');
      const registerBtn = document.getElementById('register-btn');
      const registerOptions = document.getElementById('register-options');
      const editBtn = document.getElementById('editar-btn');
      const editOptions = document.getElementById('editar-options');

      menuToggle.addEventListener('click', () => {
        sidebar.classList.toggle('hidden');
      });

      registerBtn.addEventListener('click', () => {
        registerOptions.classList.toggle('show');
      });
      editBtn.addEventListener('click', () => {
        editOptions.classList.toggle('show');
      });