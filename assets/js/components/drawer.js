// Enquiry Side Drawer
function openEnquiryDrawer(productName = '') {
  const backdrop = document.getElementById('drawerBackdrop');
  const drawer = document.getElementById('enquiryDrawer');
  const prodInput = document.getElementById('drawerProductInput');
  if (prodInput && productName) prodInput.value = productName;
  if (backdrop) backdrop.classList.add('open');
  if (drawer) drawer.classList.add('open');
}
function closeEnquiryDrawer() {
  const backdrop = document.getElementById('drawerBackdrop');
  const drawer = document.getElementById('enquiryDrawer');
  if (backdrop) backdrop.classList.remove('open');
  if (drawer) drawer.classList.remove('open');
}
