function validateRegisterForm() {
  const form = document.getElementById('registerForm');
  if (!form) return true;
  const name = document.getElementById('name');
  const email = document.getElementById('email');
  const password = document.getElementById('password');
  const confirm = document.getElementById('confirm_password');
  const namePattern = /^[A-Za-z ]+$/;
  if (!name.value.trim() || !namePattern.test(name.value)) {
    alert('Name must contain only letters and spaces.');
    name.focus();
    return false;
  }
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!email.value.trim() || !emailPattern.test(email.value)) {
    alert('Enter a valid email address.');
    email.focus();
    return false;
  }
  if (password.value.length < 6) {
    alert('Password must be at least 6 characters.');
    password.focus();
    return false;
  }
  if (password.value !== confirm.value) {
    alert('Passwords do not match.');
    confirm.focus();
    return false;
  }
  return true;
}

function validateContactForm() {
  const form = document.getElementById('contactForm');
  if (!form) return true;
  const name = document.getElementById('name');
  const email = document.getElementById('email');
  const message = document.getElementById('message');
  const namePattern = /^[A-Za-z ]+$/;
  if (!name.value.trim() || !namePattern.test(name.value)) {
    alert('Name must contain only letters and spaces.');
    name.focus();
    return false;
  }
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!email.value.trim() || !emailPattern.test(email.value)) {
    alert('Enter a valid email address.');
    email.focus();
    return false;
  }
  if (!message.value.trim() || message.value.trim().length < 10) {
    alert('Message must be at least 10 characters.');
    message.focus();
    return false;
  }
  return true;
}
