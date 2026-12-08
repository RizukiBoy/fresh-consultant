(function () {
	"use strict";

	var searchToggle = document.querySelector("[data-search-toggle]");
	var searchPanel = document.querySelector("[data-search-panel]");
	var menuToggle = document.querySelector("[data-menu-toggle]");
	var nav = document.querySelector("[data-nav]");

	if (searchToggle && searchPanel) {
		searchToggle.addEventListener("click", function () {
			var isOpen = searchPanel.classList.toggle("is-open");
			searchToggle.setAttribute("aria-expanded", isOpen ? "true" : "false");

			if (isOpen) {
				var input = searchPanel.querySelector('input[type="search"]');
				if (input) {
					input.focus();
				}
			}
		});
	}

	if (menuToggle && nav) {
		menuToggle.addEventListener("click", function () {
			var isOpen = nav.classList.toggle("is-open");
			menuToggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
		});
	}

	if (nav) {
		var parents = nav.querySelectorAll(".menu-item-has-children");

		Array.prototype.forEach.call(parents, function (parent) {
			var link = parent.querySelector(":scope > a");
			var subMenu = parent.querySelector(":scope > .sub-menu");
			var toggle = parent.querySelector(":scope > .submenu-toggle");

			if (!subMenu) {
				return;
			}

			if (!toggle) {
				toggle = document.createElement("button");
				toggle.type = "button";
				toggle.className = "submenu-toggle";
				toggle.setAttribute("aria-label", "Buka submenu");
				toggle.setAttribute("aria-expanded", "false");
				toggle.innerHTML = "<span></span>";
				if (link && link.parentNode === parent) {
					link.insertAdjacentElement("afterend", toggle);
				} else {
					parent.insertBefore(toggle, subMenu);
				}
			}

			toggle.addEventListener("click", function () {
				var isOpen = subMenu.classList.toggle("is-open");
				toggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
			});
		});
	}
})();
