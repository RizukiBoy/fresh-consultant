(function () {
	"use strict";

	var wizard = document.querySelector(".massal-wizard");
	if (!wizard) {
		return;
	}

	var form = wizard.querySelector(".massal-form");
	var panels = Array.prototype.slice.call(wizard.querySelectorAll(".wizard-panel"));
	var indicators = Array.prototype.slice.call(wizard.querySelectorAll(".wizard-step"));
	var current = 1;

	var pelatihan = wizard.querySelector("#massal_pelatihan");
	var pelatihanLain = wizard.querySelector("#massal_pelatihan_lain");

	function toggleOther(shouldFocus) {
		if (!pelatihan || !pelatihanLain || "SELECT" !== pelatihan.tagName) {
			return;
		}

		var isOther = pelatihan.value === "__other__";
		pelatihanLain.hidden = !isOther;
		pelatihanLain.disabled = !isOther;
		pelatihanLain.required = isOther;

		if (isOther && shouldFocus) {
			pelatihanLain.focus();
		}
	}

	if (pelatihan && pelatihanLain) {
		pelatihan.addEventListener("change", function () {
			toggleOther(true);
		});
		toggleOther(false);
	}

	function show(step) {
		current = step;

		panels.forEach(function (panel) {
			panel.classList.toggle("is-active", Number(panel.getAttribute("data-panel")) === step);
		});

		indicators.forEach(function (indicator) {
			var number = Number(indicator.getAttribute("data-step-indicator"));
			indicator.classList.toggle("is-active", number === step);
			indicator.classList.toggle("is-complete", number < step);
		});

		var top = wizard.getBoundingClientRect().top + window.pageYOffset - 120;
		window.scrollTo({ top: top, behavior: "smooth" });
	}

	function validatePanel(step) {
		var panel = panels.filter(function (item) {
			return Number(item.getAttribute("data-panel")) === step;
		})[0];

		if (!panel) {
			return true;
		}

		var fields = panel.querySelectorAll("input, select, textarea");
		for (var i = 0; i < fields.length; i++) {
			if (!fields[i].checkValidity()) {
				fields[i].reportValidity();
				return false;
			}
		}

		return true;
	}

	wizard.addEventListener("click", function (event) {
		var next = event.target.closest("[data-next]");
		if (next) {
			if (validatePanel(current)) {
				show(Number(next.getAttribute("data-next")));
			}
			return;
		}

		var prev = event.target.closest("[data-prev]");
		if (prev) {
			show(Number(prev.getAttribute("data-prev")));
		}
	});

	form.addEventListener("submit", function (event) {
		event.preventDefault();
	});
})();
