document.addEventListener('DOMContentLoaded', () => {

  /* ================= SIGNUP ================= */
  const signupForm = document.getElementById('signupForm');
  if (signupForm) {
    signupForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value;
      const confirm = document.getElementById('confirm').value;

      if (!email || !password || !confirm) {
        alert('Please fill in all fields');
        return;
      }

      if (password !== confirm) {
        alert('Passwords do not match');
        return;
      }

      const data = new URLSearchParams();
      data.append('email', email);
      data.append('password', password);
      data.append('confirm', confirm);

      const res = await fetch('../backend/signup.php', {
        method: 'POST',
        credentials: 'include',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: data
      });

      const json = await res.json();

      if (res.ok && json.success) {
        location.href = 'index.html';
      } else {
        alert(json.error || 'Signup failed');
      }
    });
  }

  /* ================= LOGIN ================= */
  const loginForm = document.getElementById('loginForm');
  if (loginForm) {
    loginForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value;

      if (!email || !password) {
        alert('Email and password are required');
        return;
      }

      const data = new URLSearchParams();
      data.append('email', email);
      data.append('password', password);

      const res = await fetch('../backend/login.php', {
        method: 'POST',
        credentials: 'include',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: data
      });

      const json = await res.json();

      if (res.ok && json.success) {
        location.href = 'index.html';
      } else {
        alert(json.error || 'Login failed');
      }
    });
  }

  /* ================= DASHBOARD ================= */
  const addForm = document.getElementById('addForm');
  const tasksEl = document.getElementById('tasks');
  const logoutBtn = document.getElementById('logoutBtn');

  async function loadTasks() {
    const res = await fetch('../backend/read.php', { credentials: 'include' });
    if (!res.ok) {
      location.href = 'login.html';
      return;
    }

    const json = await res.json();
    tasksEl.innerHTML = '';

    json.tasks.forEach(t => {
      const li = document.createElement('li');
      li.className = 'task';
      li.innerHTML = `
        <div>
          <div>${escapeHtml(t.task)}</div>
          <div class="meta">${new Date(t.created_at).toLocaleString()}</div>
        </div>
        <button class="delete">Delete</button>
      `;

      li.querySelector('.delete').addEventListener('click', async () => {
        const d = new URLSearchParams();
        d.append('id', t.id);

        const r = await fetch('../backend/delete.php', {
          method: 'POST',
          credentials: 'include',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
          },
          body: d
        });

        if (r.ok) loadTasks();
        else alert('Delete failed');
      });

      tasksEl.appendChild(li);
    });
  }

  if (addForm) {
    addForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      const task = document.getElementById('taskInput').value.trim();
      if (!task) return;

      const data = new URLSearchParams();
      data.append('task', task);

      const res = await fetch('../backend/add.php', {
        method: 'POST',
        credentials: 'include',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: data
      });

      if (res.ok) {
        document.getElementById('taskInput').value = '';
        loadTasks();
      } else {
        alert('Add failed');
      }
    });

    loadTasks();
  }

    if (logoutBtn) {
    logoutBtn.addEventListener('click', async () => {
      await fetch('../backend/logout.php', { credentials: 'include' });
      location.href = 'login.html';
    });
  }

  function escapeHtml(str) {
    return str.replace(/[&<>"']/g, c =>
      ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c])
    );
  }
});