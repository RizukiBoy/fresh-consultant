(function () {
	"use strict";

	var nav = document.querySelector(".overview-subnav");
	if (!nav) {
		return;
	}

	var links = Array.prototype.slice.call(nav.querySelectorAll(".overview-subnav__list a"));
	var sections = Array.prototype.slice.call(document.querySelectorAll(".overview-section[data-section]"));
	var lockUntil = 0;

	function setActive(id) {
		links.forEach(function (link) {
			link.classList.toggle("is-active", link.getAttribute("href") === "#" + id);
		});
	}

	Array.prototype.forEach.call(document.querySelectorAll(".overview-section__toggle"), function (button) {
		button.addEventListener("click", function () {
			var expanded = button.getAttribute("aria-expanded") === "true";
			button.setAttribute("aria-expanded", expanded ? "false" : "true");

			var panel = document.getElementById(button.getAttribute("aria-controls"));
			if (panel) {
				panel.classList.toggle("is-open", !expanded);
			}
		});
	});

	links.forEach(function (link) {
		link.addEventListener("click", function () {
			var id = link.getAttribute("href").slice(1);
			var target = document.getElementById(id);

			if (target) {
				var button = target.querySelector(".overview-section__toggle");
				var panel = target.querySelector(".overview-section__panel");

				if (button && panel && !panel.classList.contains("is-open")) {
					button.setAttribute("aria-expanded", "true");
					panel.classList.add("is-open");
				}
			}

			setActive(id);
			lockUntil = Date.now() + 900;
		});
	});

	function updateActive() {
		if (!sections.length || Date.now() < lockUntil) {
			return;
		}

		var offset = 160;
		var current = sections[0].id;

		sections.forEach(function (section) {
			if (section.getBoundingClientRect().top - offset <= 0) {
				current = section.id;
			}
		});

		setActive(current);
	}

	window.addEventListener("scroll", updateActive, { passive: true });
	updateActive();
})();
