// Copy column headings onto cells so phone layouts can label them
document.querySelectorAll('table').forEach(t => {
  const heads = [...t.querySelectorAll('thead th')].map(th => th.textContent.trim());
  t.querySelectorAll('tbody tr').forEach(tr => [...tr.cells].forEach((td, i) => {
    if (td.colSpan === 1) td.dataset.label = heads[i];
    if (!td.children.length && !td.textContent.trim()) td.textContent = '';
  }));
});
