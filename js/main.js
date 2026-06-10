// NAVBAR SCROLL
const navbar = document.getElementById('navbar');
if (window.location.pathname.includes('/pages/')) {
  navbar.classList.add('scrolled');
}
window.addEventListener('scroll', () => {
  if (window.scrollY > 20) navbar.classList.add('scrolled');
  else {
    if (window.location.pathname.includes('/pages/')) return;
    navbar.classList.remove('scrolled');
  }
});
 
// BURGER MENU → SIDEBAR ESPACES
const burger = document.getElementById('burger');
const navLinks = document.querySelector('.nav-links');
 
const sidebar = document.createElement('div');
sidebar.id = 'role-sidebar';
sidebar.innerHTML = `
  <div id="role-overlay"></div>
  <div id="role-panel">
    <div class="role-header">
      <span>Espace</span>
      <button id="role-close">&times;</button>
    </div>
    <a href="/academy/enseignant/login.php" class="role-item">
      <div class="role-icon"><i class="fi fi-rr-chalkboard-user"></i></div>
      <div>
        <strong>Enseignant</strong>
        <p>Mes cours &amp; eleves</p>
      </div>
    </a>
    <a href="/academy/etudiant/login.php" class="role-item">
      <div class="role-icon"><i class="fi fi-rr-backpack"></i></div>
      <div>
        <strong>Etudiant</strong>
        <p>Mon espace</p>
      </div>
    </a>
  </div>
`;
document.body.appendChild(sidebar);
 
const sideStyle = document.createElement('style');
sideStyle.textContent = `
  #role-overlay {
    position: fixed; inset: 0;
    background: rgba(43,29,19,.4);
    z-index: 998; opacity: 0;
    pointer-events: none;
    transition: opacity .3s;
  }
  #role-panel {
    position: fixed; top: 0; right: -260px;
    width: 240px; height: 100vh;
    background: #f5efe6;
    z-index: 999;
    box-shadow: -6px 0 24px rgba(43,29,19,.12);
    transition: right .3s cubic-bezier(.4,0,.2,1);
    display: flex; flex-direction: column;
  }
  #role-sidebar.open #role-overlay { opacity: 1; pointer-events: all; }
  #role-sidebar.open #role-panel { right: 0; }
  .role-header {
    display: flex; align-items: center;
    justify-content: space-between;
    padding: 20px 20px 14px;
    border-bottom: 1px solid #d9cbb6;
  }
  .role-header span {
    font-family: 'Fraunces', serif;
    font-size: .85rem; font-weight: 400;
    color: #2b1d13; text-transform: uppercase;
    letter-spacing: .8px;
  }
  #role-close {
    background: none; border: none;
    font-size: 1.1rem; cursor: pointer;
    color: #8b7866; padding: 3px 7px;
    border-radius: 6px; transition: background .2s;
    line-height: 1;
  }
  #role-close:hover { background: #ebe2d3; color: #2b1d13; }
  .role-item {
    display: flex; align-items: center; gap: 13px;
    padding: 16px 20px;
    text-decoration: none; color: #2b1d13;
    border-bottom: 1px solid #ebe2d3;
    transition: background .2s;
  }
  .role-item:hover { background: #ebe2d3; }
  .role-item:hover .role-icon { background: #2b1d13; color: #f5efe6; }
  .role-icon {
    width: 38px; height: 38px;
    border-radius: 10px;
    background: #ebe2d3;
    display: flex; align-items: center;
    justify-content: center;
    font-size: 1rem; color: #2b1d13;
    flex-shrink: 0; transition: all .2s;
  }
  .role-item strong {
    font-family: 'DM Sans', sans-serif;
    font-size: .88rem; font-weight: 600;
    display: block; color: #2b1d13;
  }
  .role-item p {
    font-size: .72rem; color: #8b7866;
    margin: 2px 0 0;
  }
`;
document.head.appendChild(sideStyle);
 
if (burger) {
  burger.addEventListener('click', () => {
    sidebar.classList.toggle('open');
    if (navLinks) navLinks.classList.remove('open');
  });
}
 
const roleClose = document.getElementById('role-close');
const roleOverlay = document.getElementById('role-overlay');
if (roleClose) roleClose.addEventListener('click', () => sidebar.classList.remove('open'));
if (roleOverlay) roleOverlay.addEventListener('click', () => sidebar.classList.remove('open'));
 
if (navLinks) {
  document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
      navLinks.classList.remove('open');
      sidebar.classList.remove('open');
    });
  });
}
 
// SMOOTH SCROLL
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function(e) {
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      e.preventDefault();
      const top = target.getBoundingClientRect().top + window.scrollY - 80;
      window.scrollTo({ top, behavior: 'smooth' });
    }
  });
});
 
// ANIMATION SCROLL
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) entry.target.classList.add('visible');
  });// NAVBAR SCROLL
const navbar = document.getElementById('navbar');
if (window.location.pathname.includes('/pages/')) {
  navbar.classList.add('scrolled');
}
window.addEventListener('scroll', () => {
  if (window.scrollY > 20) navbar.classList.add('scrolled');
  else {
    if (window.location.pathname.includes('/pages/')) return;
    navbar.classList.remove('scrolled');
  }
});
 
// BURGER MENU → SIDEBAR
const burger = document.getElementById('burger');
const navLinks = document.querySelector('.nav-links');
 
const sidebar = document.createElement('div');
sidebar.id = 'role-sidebar';
sidebar.innerHTML = `
  <div id="role-overlay"></div>
  <div id="role-panel">
    <div class="role-header">
      <span>Espace</span>
      <button id="role-close">&times;</button>
    </div>
    <a href="/academy/enseignant/login.php" class="role-item">
      <div class="role-icon"><i class="fi fi-rr-chalkboard-user"></i></div>
      <div>
        <strong>Enseignant</strong>
        <p>Mes cours &amp; eleves</p>
      </div>
    </a>
    <a href="/academy/etudiant/login.php" class="role-item">
      <div class="role-icon"><i class="fi fi-rr-backpack"></i></div>
      <div>
        <strong>Etudiant</strong>
        <p>Mon espace</p>
      </div>
    </a>
    <div class="role-divider"></div>
    <div class="role-lang-title">Langue</div>
    <div class="role-lang-btns">
      <button class="role-lang-btn" onclick="setLang('fr');closeSidebar()">FR</button>
      <button class="role-lang-btn" onclick="setLang('en');closeSidebar()">EN</button>
      <button class="role-lang-btn" onclick="setLang('ar');closeSidebar()">ع</button>
    </div>
  </div>
`;
document.body.appendChild(sidebar);
 
const sideStyle = document.createElement('style');
sideStyle.textContent = `
  #role-overlay {
    position: fixed; inset: 0;
    background: rgba(43,29,19,.35);
    z-index: 998; opacity: 0;
    pointer-events: none;
    transition: opacity .25s;
  }
  #role-panel {
    position: fixed; top: 0; right: -220px;
    width: 200px; height: 100vh;
    background: #f5efe6;
    z-index: 999;
    box-shadow: -4px 0 20px rgba(43,29,19,.1);
    transition: right .28s cubic-bezier(.4,0,.2,1);
    display: flex; flex-direction: column;
  }
  #role-sidebar.open #role-overlay { opacity: 1; pointer-events: all; }
  #role-sidebar.open #role-panel { right: 0; }
  .role-header {
    display: flex; align-items: center;
    justify-content: space-between;
    padding: 16px 16px 12px;
    border-bottom: 1px solid #d9cbb6;
  }
  .role-header span {
    font-family: 'Fraunces', serif;
    font-size: .78rem; color: #2b1d13;
    text-transform: uppercase; letter-spacing: .8px;
  }
  #role-close {
    background: none; border: none;
    font-size: 1rem; cursor: pointer;
    color: #8b7866; padding: 2px 6px;
    border-radius: 5px; transition: background .2s;
    line-height: 1;
  }
  #role-close:hover { background: #ebe2d3; color: #2b1d13; }
  .role-item {
    display: flex; align-items: center; gap: 11px;
    padding: 13px 16px;
    text-decoration: none; color: #2b1d13;
    border-bottom: 1px solid #ebe2d3;
    transition: background .2s;
  }
  .role-item:hover { background: #ebe2d3; }
  .role-item:hover .role-icon { background: #2b1d13; color: #f5efe6; }
  .role-icon {
    width: 34px; height: 34px;
    border-radius: 9px;
    background: #ebe2d3;
    display: flex; align-items: center;
    justify-content: center;
    font-size: .9rem; color: #2b1d13;
    flex-shrink: 0; transition: all .2s;
  }
  .role-item strong {
    font-family: 'DM Sans', sans-serif;
    font-size: .83rem; font-weight: 600;
    display: block; color: #2b1d13;
  }
  .role-item p {
    font-size: .68rem; color: #8b7866; margin: 1px 0 0;
  }
  .role-divider { height: 1px; background: #d9cbb6; margin: 6px 0; flex-shrink: 0; }
  .role-lang-title {
    font-family: 'DM Sans', sans-serif;
    font-size: .65rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 1px;
    color: #8b7866; padding: 4px 16px 6px;
  }
  .role-lang-btns {
    display: flex; gap: 7px; padding: 4px 16px 16px;
  }
  .role-lang-btn {
    flex: 1; padding: 7px 0;
    background: #ebe2d3; border: 1px solid #d9cbb6;
    border-radius: 7px; font-size: .8rem;
    font-family: 'DM Sans', sans-serif;
    font-weight: 600; color: #2b1d13;
    cursor: pointer; transition: all .2s;
  }
  .role-lang-btn:hover { background: #2b1d13; color: #f5efe6; border-color: #2b1d13; }
`;
document.head.appendChild(sideStyle);
 
function closeSidebar() {
  sidebar.classList.remove('open');
}
 
if (burger) {
  burger.addEventListener('click', () => {
    sidebar.classList.toggle('open');
    if (navLinks) navLinks.classList.remove('open');
  });
}
 
const roleClose = document.getElementById('role-close');
const roleOverlay = document.getElementById('role-overlay');
if (roleClose) roleClose.addEventListener('click', () => sidebar.classList.remove('open'));
if (roleOverlay) roleOverlay.addEventListener('click', () => sidebar.classList.remove('open'));
 
if (navLinks) {
  document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
      navLinks.classList.remove('open');
      sidebar.classList.remove('open');
    });
  });
}
 
// SMOOTH SCROLL
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function(e) {
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      e.preventDefault();
      const top = target.getBoundingClientRect().top + window.scrollY - 80;
      window.scrollTo({ top, behavior: 'smooth' });
    }
  });
});
 
// ANIMATION SCROLL
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) entry.target.classList.add('visible');
  });
}, { threshold: 0.1 });
 
document.querySelectorAll('.card, .actu-card, .apropos-grid').forEach(el => {
  el.classList.add('fade-in');
  observer.observe(el);
});
 
const style = document.createElement('style');
style.textContent = `
  .fade-in { opacity: 0; transform: translateY(24px); transition: opacity 0.5s ease, transform 0.5s ease; }
  .fade-in.visible { opacity: 1; transform: translateY(0); }
`;
document.head.appendChild(style);
}, { threshold: 0.1 });
 
document.querySelectorAll('.card, .actu-card, .apropos-grid').forEach(el => {
  el.classList.add('fade-in');
  observer.observe(el);
});
 
const style = document.createElement('style');
style.textContent = `
  .fade-in { opacity: 0; transform: translateY(24px); transition: opacity 0.5s ease, transform 0.5s ease; }
  .fade-in.visible { opacity: 1; transform: translateY(0); }
`;
document.head.appendChild(style);