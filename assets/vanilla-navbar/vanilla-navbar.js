const navbarMenu = document.getElementById('navbar');
const burgerMenu = document.getElementById('burger');
const overlayMenu = document.querySelector('.overlay');

// Toggle Menu and Overlay Function
burgerMenu.addEventListener('click', toggleMenu);
overlayMenu.addEventListener('click', toggleMenu);

function toggleMenu() {
	navbarMenu.classList.toggle('active');
	overlayMenu.classList.toggle('active');
}

// Toggle and Collapsible SubMenu Function
navbarMenu.addEventListener('click', toggleSubMenu);

function toggleSubMenu(e) {
	if (e.target.hasAttribute('data-toggle') && window.innerWidth <= 992) {
		e.preventDefault();
		const menuDropdown = e.target.parentElement;

		// If menu-dropdown is Expanded, then Collapse It
		if (menuDropdown.classList.contains('active')) {
			collapseSubMenu();
		} else {
			// Collapse the Existing Expanded menu-dropdown
			if (navbarMenu.querySelector('.menu-dropdown.active')) {
				collapseSubMenu();
			}

			// Expanded the New menu-dropdown
			menuDropdown.classList.add('active');
			const subMenu = menuDropdown.querySelector('.submenu');
			subMenu.style.maxHeight = subMenu.scrollHeight + 'px';
		}
	}
}

function collapseSubMenu() {
	navbarMenu.querySelector('.menu-dropdown.active .submenu').removeAttribute('style');
	navbarMenu.querySelector('.menu-dropdown.active').classList.remove('active');
}

// Fixed Resize Window Function
window.addEventListener('resize', resizeWindow);

function resizeWindow() {
	if (window.innerWidth > 992) {
		if (navbarMenu.classList.contains('active')) {
			toggleMenu();
		}
		if (navbarMenu.querySelector('.menu-dropdown.active')) {
			collapseSubMenu();
		}
	}
}
