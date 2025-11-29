<script>
  function logout() {
    // Clear login state
    localStorage.removeItem('isLoggedIn');

    // Redirect back to login
    window.location.href = 'login.html';
  }

  // Guard: if user is not logged in, kick them back to login
  (function checkLogin() {
    const loggedIn = localStorage.getItem('isLoggedIn');
    if (!loggedIn && !location.pathname.endsWith('login.html')) {
      window.location.replace('login.html');
    }
  })();
</script>
