(function () {
	"use strict";

	var filters = document.querySelectorAll("[data-filter]");

	function closeAll(except) {
		Array.prototype.forEach.call(filters, function (filter) {
			if (filter === except) {
				return;
			}
			filter.classList.remove("is-open");
			var toggle = filter.querySelector(".filter__toggle");
			if (toggle) {
				toggle.setAttribute("aria-expanded", "false");
			}
		});
	}

	Array.prototype.forEach.call(filters, function (filter) {
		var toggle = filter.querySelector(".filter__toggle");
		var label = filter.querySelector(".filter__label");
		var menu = filter.querySelector(".filter__menu");

		if (!toggle || !menu) {
			return;
		}

		toggle.addEventListener("click", function (event) {
			event.stopPropagation();
			var isOpen = filter.classList.toggle("is-open");
			toggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
			closeAll(isOpen ? filter : null);
		});

		menu.addEventListener("click", function (event) {
			var button = event.target.closest("button");
			if (!button) {
				return;
			}
			if (label) {
				label.textContent = button.textContent;
			}
			filter.classList.remove("is-open");
			toggle.setAttribute("aria-expanded", "false");
		});
	});

	document.addEventListener("click", function () {
		closeAll(null);
	});
})();
