document.addEventListener('click', function (e) {
  const link = e.target.closest('[data-confirm]');
  if (link && !confirm(link.dataset.confirm)) e.preventDefault();
});
