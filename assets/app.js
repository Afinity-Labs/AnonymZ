const menuToggle = document.getElementById('menuToggle');
const siteMenu = document.getElementById('siteMenu');
const pages = document.querySelectorAll('[data-page]');

function setMenuOpen(open) {
  siteMenu.hidden = !open;
  menuToggle.setAttribute('aria-expanded', String(open));
}

menuToggle.hidden = false;
menuToggle.addEventListener('click', () => setMenuOpen(siteMenu.hidden));
document.addEventListener('click', event => {
  const section = event.target.closest('[data-section]');
  if (section) {
    const page = document.getElementById(section.dataset.section);
    pages.forEach(item => { item.hidden = item !== page; });
    setMenuOpen(false);
    page.querySelector('h1').focus();
  } else if (!menuToggle.contains(event.target) && !siteMenu.contains(event.target)) {
    setMenuOpen(false);
  }
});

document.addEventListener('keydown', event => {
  if (event.key === 'Escape' && !siteMenu.hidden) {
    setMenuOpen(false);
    menuToggle.focus();
  }
});

const form = document.getElementById('linkForm');
const input = document.getElementById('urlInput');
const error = document.getElementById('urlError');
const outputSection = document.getElementById('anonymizedUrlSection');
const output = document.getElementById('anonymizedUrl');
const openLink = document.getElementById('useLink');
const previewLink = document.getElementById('previewLink');
const status = document.getElementById('linkStatus');

document.getElementById('generateButton').textContent = 'Open destination';

function parseDestination(value) {
  if (!value || /[^\x20-\x7e]|\\/.test(value)) return null;

  const candidate = value.replace(/ /g, '%20');
  const hasScheme = /^https?:\/\//i.test(candidate);
  const bareHost = /^(?:\[[0-9a-f:.]+\]|[a-z0-9.-]+)(?::[0-9]+)?(?:[/?#]|$)/i;
  if (!hasScheme && !bareHost.test(candidate)) return null;

  const destination = hasScheme ? candidate : 'https://' + candidate;
  const authority = destination.slice(destination.indexOf('://') + 3).split(/[/?#]/, 1)[0];
  if (destination.length > 4096 || !authority || authority.includes('@')) return null;

  try {
    return new URL(destination);
  } catch {
    return null;
  }
}

function showInputError(message) {
  input.setAttribute('aria-invalid', 'true');
  error.textContent = message;
  input.focus();
}

input.addEventListener('input', () => {
  input.removeAttribute('aria-invalid');
  error.textContent = '';
  outputSection.hidden = true;
  status.textContent = '';
});

form.addEventListener('submit', event => {
  event.preventDefault();
  const value = input.value.trim();
  const parsed = parseDestination(value);
  const host = parsed?.hostname.replace(/\.$/, '');
  const serviceHosts = [location.hostname.replace(/\.$/, ''), 'anonymz.io', 'www.anonymz.io'];

  if (!parsed || parsed.port === '0' || serviceHosts.includes(host)) {
    showInputError('Enter a valid HTTP or HTTPS URL for another site.');
    return;
  }

  const shareLink = new URL('/', location.origin);
  shareLink.searchParams.set('url', value);
  shareLink.search = shareLink.search.replace(/%3A/g, ':').replace(/%2F/g, '/');
  if (shareLink.search.length > 8000) {
    showInputError('The shareable link is too long. Use a shorter destination URL.');
    return;
  }

  output.value = shareLink.href;
  openLink.href = shareLink.href;
  previewLink.href = '/preview' + shareLink.search;
  outputSection.hidden = false;
  status.textContent = 'Link ready.';
  openLink.click();
});

document.getElementById('copyLink').addEventListener('click', async () => {
  try {
    await navigator.clipboard.writeText(output.value);
    status.textContent = 'Link copied.';
  } catch {
    output.focus();
    output.select();
    status.textContent = 'Link selected. Use your device’s copy command.';
  }
});
