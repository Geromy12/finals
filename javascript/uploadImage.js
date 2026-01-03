document.addEventListener('DOMContentLoaded', function() {
  const fileInput = document.querySelector('.image');
  const preview = document.getElementById('preview');
  const defaultText = document.querySelector('.txt');

  if (!fileInput || !preview || !defaultText) return; 

  fileInput.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        preview.src = e.target.result;
        preview.style.display = 'block';
        defaultText.style.display = 'none';
      }
      reader.readAsDataURL(file);
    } else {
      preview.src = '';
      preview.style.display = 'none';
      defaultText.style.display = 'block';
    }
  });
});