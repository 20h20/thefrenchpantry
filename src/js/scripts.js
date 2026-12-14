/*include /libs/jquery.core.js*/
/*include /libs/slick.js*/
/*include /libs/jquery.fancybox.js*/
/*include /libs/smoothscroll.js*/
/*include /libs/move.js*/

var Master = {
    onscroll : function(){
        cg_Move.scroll_slides();
    },
};

$(window).on( 'scroll', function(){
    Master.onscroll();
});


(function($) { 
	var Master = {
		onready : function(){


			//////////////// PICTURE HERO PARALLAX (Multi-sections) ////////////////
			(function() {
				var elems = document.querySelectorAll('.parallax-image');
				if (!elems.length) return;

				// Préférence "réduire les animations" : pas de parallaxe
				if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
			  
				// Par défaut si pas de data-speed
				var DEFAULT_SPEED = 0.1;
			  
				// On garde la liste des éléments activés (visible)
				var active = new Set();
				var ticking = false;
			  
				function onFrame() {
				  ticking = false;
				  if (active.size === 0) return;
			  
				  // Pour chaque élément visible, calcule la translation selon sa position dans le viewport
				  var viewportHeight = window.innerHeight || document.documentElement.clientHeight;
				  active.forEach(function(el) {
					var speed = parseFloat(el.dataset.speed);
					if (isNaN(speed)) speed = DEFAULT_SPEED;
			  
					var rect = el.getBoundingClientRect();
					// centre de l'élément relatif au centre du viewport (-viewportHeight/2 .. +viewportHeight/2)
					var elemCenter = rect.top + rect.height / 2;
					var viewportCenter = viewportHeight / 2;
					var distanceFromCenter = elemCenter - viewportCenter;
			  
					// Normaliser par la hauteur du viewport pour éviter translations énormes
					var normalized = distanceFromCenter / viewportHeight;
			  
					// Calcule le translateY final
					var translateY = normalized * viewportHeight * speed;
			  
					// Application (arrondi pour éviter sous-pixels fous)
					el.style.transform = 'translateY(' + translateY.toFixed(2) + 'px)';
				  });
				}
			  
				function requestTick() {
				  if (!ticking) {
					ticking = true;
					requestAnimationFrame(onFrame);
				  }
				}
			  
				// Observer : on active quand élément visible >= 0.05 (5%)
				var io = new IntersectionObserver(function(entries) {
				  entries.forEach(function(entry) {
					var el = entry.target;
					if (entry.isIntersecting) {
					  active.add(el);
					  // On calcule immédiatement une frame pour éviter latence au premier affichage
					  requestTick();
					} else {
					  // désactiver et réinitialiser la transform
					  if (active.has(el)) active.delete(el);
					  el.style.transform = 'translateY(0px)';
					}
				  });
				}, {
				  threshold: 0.05
				});
			  
				elems.forEach(function(el) {
				  // defensive: si la classe est sur le <source>, remonter jusqu'à la vidéo/image
				  if (el.tagName.toLowerCase() === 'source') {
					var parent = el.parentElement;
					if (parent) el = parent;
				  }
			  
				  // ensure block-level for videos if needed
				  if (el.tagName.toLowerCase() === 'video') {
					el.style.display = el.style.display || 'block';
				  }
			  
				  // ajout d'un hint pour perf (optionnel en CSS aussi)
				  el.style.willChange = el.style.willChange || 'transform';
			  
				  io.observe(el);
				});
			  
				// Listeners globaux pour déclencher une animation quand on scroll/resize
				window.addEventListener('scroll', requestTick, { passive: true });
				window.addEventListener('resize', requestTick);
			  
				// Optionnel : si tu veux que tout se recalcul immédiatement au chargement
				window.addEventListener('load', requestTick);
			  
			  })();
			  

			  /////////////////// GALLERY MASONRY ///////////////////
			if ($('body .gallery-list').length > 0){
				var grid = document.querySelector('.gallery-list');
				var items = Array.from(grid.children);

				function masonryLayout(grid, items, columns) {
					var columnHeights = new Array(columns).fill(0);
					var gridWidth = grid.offsetWidth;
					var itemWidth = gridWidth / columns;

					items.forEach(function(item) {
						var minHeightColumn = columnHeights.indexOf(Math.min.apply(null, columnHeights));
						item.style.position = 'absolute';
						item.style.width = itemWidth + 'px';
						item.style.top = columnHeights[minHeightColumn] + 'px';
						item.style.left = (minHeightColumn * itemWidth) + 'px';
						columnHeights[minHeightColumn] += item.offsetHeight;
					});
					grid.style.position = 'relative';
					grid.style.height = Math.max.apply(null, columnHeights) + 'px';
				}

				function initMasonry() {
					var windowWidth = window.innerWidth;
					if (windowWidth > 768) {
							masonryLayout(grid, items, 3);
					} else if (windowWidth < 768) {
								masonryLayout(grid, items, 2); 
					} else {
						items.forEach(function(item) {
							item.style.position = ''; 
							item.style.width = '';
							item.style.top = '';
							item.style.left = '';
						});
						grid.style.position = '';
						grid.style.height = '';
						grid.style.display = 'flex';
					}
				}
				initMasonry();
				window.addEventListener('resize', initMasonry);
			}


			/////////////////// GALLERY TRANSLATE Y ///////////////////
			if ($('body .gallery-list').length > 0){
				document.addEventListener('scroll', function() {
					var windowWidth = window.innerWidth;
					if (windowWidth >= 768) {
						var scrollTop = window.pageYOffset || document.documentElement.scrollTop;
						var relationList = document.querySelector('.gallery-list');
						var rect = relationList.getBoundingClientRect();
						var windowHeight = window.innerHeight || document.documentElement.clientHeight;
				
						if (rect.top <= windowHeight && rect.bottom >= 0) {
							var articles = document.querySelectorAll('.gallery-list .list-el');
							var columnCount = 3;
							var columnWidth = relationList.offsetWidth / columnCount;
				
							articles.forEach(function(article) {
								var rect = article.getBoundingClientRect();
								var columnIndex = Math.floor(rect.left / columnWidth);
								if (columnIndex === 0) {
									article.style.transform = 'translateY(' + (scrollTop * -0.3) + 'px)';
								} else if (columnIndex === 1) {
									article.style.transform = 'translateY(' + (scrollTop * 0.1) + 'px)';
								} else if (columnIndex === 2) {
									article.style.transform = 'translateY(' + (scrollTop * -0.3) + 'px)';
								}
							});
						}
					} else {
						var articles = document.querySelectorAll('.gallery-list .list-el');
						articles.forEach(function(article) {
							article.style.transform = '';
						});
					}
				});
			}


			/////////////////// GALLERY PARALLAXE ///////////////////
			var items = document.querySelectorAll(".gallery-list .list-el");
			function updateEffects() {
				items.forEach(function(item) {
					var rect = item.getBoundingClientRect();
					var windowHeight = window.innerHeight;
					var scrollProgress = Math.max(0, Math.min(1, 1 - rect.top / windowHeight));
					var parallaxOffset = -100 + (100 * scrollProgress); // Déplace l'image vers le haut
					var image = item.querySelector(".parallax-img");
					if (image) {
						image.style.transform = "translateY(" + parallaxOffset + "px)";
					}
				});
			}
			window.addEventListener("scroll", updateEffects);
			window.addEventListener("resize", updateEffects);
			updateEffects();


			/////////////////// SLIDER GALLERY ///////////////////
			$('.cbo-galleryslider .galleryslider-list').slick({
				arrows : false,
				dots: false,
				speed: 40000,
				slidesToShow: 4,
				slidesToScroll: 4,
				infinite: true,
				adaptiveHeight: true,
				// Défilement continu désactivé si "réduire les animations" (WCAG 2.2.2)
				autoplay: !(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches),
				autoplaySpeed: 0,
				cssEase: 'linear',
				responsive: [
					{
						breakpoint: 1283,
						settings: {
							slidesToShow: 3,
							slidesToScroll: 3
						}
					},
					{
						breakpoint: 1024,
						settings: {
							slidesToShow: 2,
							slidesToScroll: 2
						}
					},
					{
						breakpoint: 767,
						settings: {
							slidesToShow: 2,
							slidesToScroll: 2,
						}
					},
				]
			});


			/////////////////// LIGHTBOX ///////////////////
			$(".lightbox").fancybox({
				openEffect:'elastic',
				openSpeed:500,
				closeEffect:'fade',
				closeSpeed:500,
			});

			//////////////// STICKY ////////////////
			$(window).scroll(function(){
				if($(window).scrollTop()>80){
					$("header").addClass('header-scroll');
				}else{
					$("header").removeClass('header-scroll');
				}
			})
			.scroll();



























			


			


			/////////////////// SMARTPHONE NAVIGATION ///////////////////
			var $burger = $('header .burger-menu');
			var $nav = $('#header-nav');

			function toggleNav(open) {
				$nav.toggleClass('nav--open', open);
				$burger.toggleClass('burger-menu-cross', open)
					.attr('aria-expanded', open ? 'true' : 'false')
					.attr('aria-label', open ? 'Fermer la navigation principale' : 'Ouvrir la navigation principale');
				$('html').toggleClass('html--hidden', open);
			}

			$burger.on('click', function () {
				toggleNav(!$nav.hasClass('nav--open'));
			});

			// Fermeture au clavier (Échap) et retour du focus sur le bouton
			$(document).on('keydown', function (e) {
				if (e.key === 'Escape' && $nav.hasClass('nav--open')) {
					toggleNav(false);
					$burger.trigger('focus');
				}
			});


			/////////////////// HERO VIDEO - Pause / lecture ///////////////////
			(function () {
				var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

				document.querySelectorAll('.cbo-herovideo').forEach(function (hero) {
					var video = hero.querySelector('.herovideo-video');
					var toggle = hero.querySelector('.herovideo-toggle');
					if (!video || !toggle) return;

					function setState(paused) {
						toggle.setAttribute('aria-pressed', paused ? 'true' : 'false');
						toggle.setAttribute('aria-label', paused ? 'Play background video' : 'Pause background video');
					}

					// Préférence "réduire les animations" : pas de lecture auto
					if (reduceMotion) {
						video.removeAttribute('autoplay');
						video.pause();
						setState(true);
					}

					toggle.addEventListener('click', function () {
						if (video.paused) {
							var p = video.play();
							if (p && p.catch) p.catch(function () {});
							setState(false);
						} else {
							video.pause();
							setState(true);
						}
					});
				});
			})();


			/////////////////// POPIN (1 fois par session) ///////////////////
			(function () {
				var popin = document.getElementById('cbo-popin');
				if (!popin || typeof popin.showModal !== 'function') return;

				var storageKey = 'cbo-popin-' + popin.getAttribute('data-popin-id');
				var delay = parseInt(popin.getAttribute('data-popin-delay'), 10) || 0;

				// sessionStorage peut être indisponible (navigation privée, cookies bloqués)
				function isSeen() {
					try { return sessionStorage.getItem(storageKey) === '1'; } catch (e) { return false; }
				}
				function markSeen() {
					try { sessionStorage.setItem(storageKey, '1'); } catch (e) {}
				}

				if (isSeen()) return;

				function closePopin() {
					if (!popin.open || popin.classList.contains('popin--closing')) return;
					popin.classList.add('popin--closing');
					var done = function () {
						popin.classList.remove('popin--closing');
						popin.close();
					};
					var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
					reduceMotion ? done() : setTimeout(done, 300);
				}

				// Marqué comme vu dès l'ouverture : ne se rouvre pas au changement de page
				setTimeout(function () {
					if (isSeen()) return;
					popin.showModal();
					markSeen();
					$('html').addClass('html--hidden');
				}, delay * 1000);

				popin.addEventListener('close', function () {
					$('html').removeClass('html--hidden');
				});

				// Échap : on garde l'animation de sortie
				popin.addEventListener('cancel', function (e) {
					e.preventDefault();
					closePopin();
				});

				// Bouton fermer / bouton CTA
				popin.querySelectorAll('[data-popin-close]').forEach(function (el) {
					el.addEventListener('click', function () {
						closePopin();
					});
				});

				// Clic sur le fond (backdrop)
				popin.addEventListener('click', function (e) {
					if (e.target === popin) closePopin();
				});
			})();


			/////////////////// ANCRES - Défilement doux ///////////////////
			(function () {
				var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

				// Hauteur à compenser : header fixe + barre d'admin WP
				function getOffset() {
					var header = document.querySelector('header');
					var adminbar = document.getElementById('wpadminbar');
					return (header ? header.offsetHeight : 0) + (adminbar ? adminbar.offsetHeight : 0);
				}

				function getTarget(hash) {
					if (!hash || hash === '#') return null;
					try {
						return document.getElementById(decodeURIComponent(hash.slice(1)));
					} catch (e) {
						return null;
					}
				}

				function scrollToTarget(target, smooth) {
					var top = target.getBoundingClientRect().top + window.pageYOffset - getOffset();
					window.scrollTo({ top: Math.max(0, top), behavior: (smooth && !reduceMotion) ? 'smooth' : 'auto' });

					// Accessibilité : le focus clavier suit le défilement
					if (!target.hasAttribute('tabindex')) target.setAttribute('tabindex', '-1');
					target.focus({ preventScroll: true });
				}

				// Clic sur un lien vers une ancre de la page courante (#ancre ou /page/#ancre)
				document.addEventListener('click', function (e) {
					var link = e.target.closest('a[href*="#"]');
					if (!link || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey) return;
					if (link.pathname !== window.location.pathname || link.hostname !== window.location.hostname) return;

					var target = getTarget(link.hash);
					if (!target) return;

					e.preventDefault();

					// Ferme le menu mobile s'il est ouvert
					if ($('#header-nav').hasClass('nav--open')) {
						$('header .burger-menu').trigger('click');
					}

					scrollToTarget(target, true);
					if (history.pushState) history.pushState(null, '', link.hash);
				});

				// Arrivée sur une page avec une ancre dans l'URL (lien depuis une autre page)
				if (window.location.hash) {
					window.addEventListener('load', function () {
						var target = getTarget(window.location.hash);
						if (target) scrollToTarget(target, true);
					});
				}
			})();


			/////////////////// SMOOTHSCOLL ///////////////////
			CBO_Smoothscroll.init();


			//////////////// ACCORDION ////////////////
			$('.accordion-list .list-el').on('click', function () {
				var $this = $(this);
				var open = !$this.hasClass('el--open');
				$this.siblings().removeClass('el--open').find('.el-title').attr('aria-expanded', 'false');
				$this.toggleClass('el--open', open);
				$this.find('.el-title').attr('aria-expanded', open ? 'true' : 'false');
			});

			// Ouverture au clavier (Entrée / Espace) sur le titre de la question
			$('.accordion-list .el-title').on('keydown', function (e) {
				if (e.key === 'Enter' || e.key === ' ') {
					e.preventDefault();
					$(this).trigger('click');
				}
			});


			//////////////// COMMANDE (formulaire à étapes) ////////////////
			// 1. Personnes + formule de chacune · 2. Plats (selon la formule) · 3. Coordonnées · 4. Récapitulatif
			(function() {
				var roots = document.querySelectorAll('[data-order]');
				var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

				function price(value) {
					value = Math.round(value * 100) / 100;
					var parts = (value % 1 === 0 ? value.toFixed(0) : value.toFixed(2)).split('.');
					parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
					return '$' + parts.join('.');
				}

				function el(tag, className, text) {
					var node = document.createElement(tag);
					if (className) node.className = className;
					if (text !== undefined) node.textContent = text;
					return node;
				}

				function each(list, fn) {
					Array.prototype.forEach.call(list, fn);
				}

				Array.prototype.forEach.call(roots, function(root) {
					var form = root.querySelector('.order-form');
					var configInput = root.querySelector('[data-order-config]');
					if (!form || !configInput) return;

					var config;
					try { config = JSON.parse(configInput.value); } catch (e) { return; }
					var courses = config.courses || [];

					var linesEl = root.querySelector('[data-order-lines]');
					var totalEl = root.querySelector('[data-order-total]');
					var statusEl = root.querySelector('[data-order-status]');
					var submitEl = root.querySelector('[data-order-submit]');
					var backEl = root.querySelector('[data-order-back]');
					var doneEl = root.querySelector('[data-order-done]');
					var progressEl = root.querySelector('[data-order-progress]');
					var peopleEl = root.querySelector('[data-order-people]');
					var menuEl = root.querySelector('[data-order-menu]');
					var hintEl = root.querySelector('[data-order-menu-hint]');
					var reviewEl = root.querySelector('[data-order-review]');
					var panels = root.querySelectorAll('[data-order-panel]');
					var personRows = root.querySelectorAll('[data-order-person]');

					function panelIndex(selector) {
						var panel = root.querySelector(selector);
						return panel ? parseInt(panel.getAttribute('data-order-panel'), 10) : 0;
					}
					var menuStep = panelIndex('[data-order-menu-panel]');
					var reviewStep = panels.length;
					var detailsStep = reviewStep - 1;

					var step = 1;
					var reached = 1; // étape la plus avancée atteinte : seules celles-ci sont cliquables
					var lastTotal = null;
					var people = []; // [ index de formule ] par personne
					var person = 0; // personne affichée à l'étape plats
					var built = '';
					var selection = []; // selection[personne][service] = index du plat

					/* ---------- Étape 1 : personnes et formules ---------- */
					function readPeople() {
						var countInput = form.querySelector('input[name="order_people"]:checked');
						var count = countInput ? parseInt(countInput.value, 10) : 1;
						people = [];

						each(personRows, function(row) {
							var p = parseInt(row.getAttribute('data-order-person'), 10);
							var active = p < count;
							row.hidden = !active;
							each(row.querySelectorAll('input'), function(input) {
								input.disabled = !active;
							});
							if (active) {
								var checked = row.querySelector('input:checked');
								people.push(checked ? parseInt(checked.value, 10) : 0);
							}
						});
					}

					function formulaOf(p) {
						return config.formulas[people[p]];
					}

					/* ---------- Étape 2 : plats ---------- */
					function choose(p, c) {
						if (!selection[p]) selection[p] = [];
						if (selection[p][c] === undefined) selection[p][c] = 0;
						return selection[p][c];
					}

					function personLabel(p) {
						return people.length > 1 ? 'Person ' + (p + 1) : 'Your meal';
					}

					function buildMenu() {
						if (!menuEl) return;
						var key = people.join(',');
						if (key === built) return;
						built = key;
						if (person >= people.length) person = 0;

						peopleEl.innerHTML = '';
						menuEl.innerHTML = '';
						peopleEl.hidden = people.length < 2;

						people.forEach(function(f, p) {
							var formula = config.formulas[f];

							var tab = el('button', 'people-el', personLabel(p));
							tab.type = 'button';
							tab.setAttribute('data-person', p);
							peopleEl.appendChild(tab);

							var box = el('div', 'menu-person');
							box.setAttribute('data-person', p);
							box.appendChild(el('p', 'person-formula', formula.name));

							if (p > 0) {
								var copy = el('button', 'menu-copy', 'Same choices as Person 1');
								copy.type = 'button';
								copy.setAttribute('data-copy', p);
								box.appendChild(copy);
							}

							// Seuls les services inclus dans la formule de la personne
							formula.courses.forEach(function(c) {
								var course = courses[c];
								var group = el('div', 'menu-course');
								group.setAttribute('role', 'radiogroup');
								group.setAttribute('aria-label', course.name + ', ' + personLabel(p));
								group.appendChild(el('p', 'course-name', course.name));

								var dishes = el('div', 'course-dishes');
								var current = choose(p, c);
								course.dishes.forEach(function(dish, i) {
									var label = el('label', 'choice choice--dish');
									var input = el('input', 'choice-input');
									input.type = 'radio';
									input.name = 'order_menu[' + p + '][' + c + ']';
									input.value = i;
									input.checked = i === current;
									var body = el('span', 'choice-body');
									body.appendChild(el('span', 'choice-name', dish.name));
									if (dish.desc) body.appendChild(el('span', 'choice-desc', dish.desc));
									label.appendChild(input);
									label.appendChild(body);
									dishes.appendChild(label);
								});
								group.appendChild(dishes);
								box.appendChild(group);
							});
							menuEl.appendChild(box);
						});
						showPerson(person, false);
					}

					function showPerson(p, moveFocus) {
						person = p;
						each(menuEl.querySelectorAll('.menu-person'), function(box) {
							box.hidden = parseInt(box.getAttribute('data-person'), 10) !== p;
						});
						each(peopleEl.querySelectorAll('.people-el'), function(tab) {
							var active = parseInt(tab.getAttribute('data-person'), 10) === p;
							tab.classList.toggle('el--active', active);
							tab.setAttribute('aria-pressed', active ? 'true' : 'false');
						});
						if (hintEl) {
							hintEl.textContent = people.length > 1
								? 'Person ' + (p + 1) + ' of ' + people.length + ': pick one dish per course.'
								: 'Pick one dish per course.';
						}
						updateButton();
						if (moveFocus) {
							var first = menuEl.querySelector('.menu-person:not([hidden]) input:checked');
							if (first) first.focus({ preventScroll: true });
						}
					}

					// Recopie les choix de la personne 1 sur les services communs aux deux formules
					function copyFirst(p) {
						formulaOf(p).courses.forEach(function(c) {
							if (formulaOf(0).courses.indexOf(c) === -1) return;
							choose(p, c);
							selection[p][c] = choose(0, c);
						});
						each(menuEl.querySelectorAll('.menu-person[data-person="' + p + '"] input'), function(input) {
							var m = input.name.match(/\[(\d+)\]\[(\d+)\]/);
							input.checked = selection[p][m[2]] === parseInt(input.value, 10);
						});
					}

					/* ---------- Ticket ---------- */
					function line(label, value) {
						var li = el('li', 'lines-el');
						li.appendChild(el('span', 'el-label', label));
						li.appendChild(el('span', 'el-value', value));
						return li;
					}

					function total() {
						return people.reduce(function(sum, f) { return sum + config.formulas[f].price; }, 0);
					}

					function ticket() {
						// Une ligne par formule : « 2 × Starter + Main ... $100 »
						var counts = {};
						people.forEach(function(f) { counts[f] = (counts[f] || 0) + 1; });

						linesEl.innerHTML = '';
						config.formulas.forEach(function(formula, f) {
							if (!counts[f]) return;
							linesEl.appendChild(line(counts[f] + ' × ' + formula.name, price(counts[f] * formula.price)));
						});

						var value = price(total());
						if (value !== lastTotal) {
							totalEl.textContent = value;
							if (lastTotal !== null && !reduceMotion) {
								totalEl.classList.add('value--bump');
								setTimeout(function() { totalEl.classList.remove('value--bump'); }, 300);
							}
							lastTotal = value;
						}
					}

					/* ---------- Étape 4 : récapitulatif ---------- */
					function reviewSection(title, target) {
						var section = el('div', 'review-section');
						var head = el('div', 'section-head');
						head.appendChild(el('p', 'section-title', title));
						var edit = el('button', 'section-edit', 'Edit');
						edit.type = 'button';
						edit.setAttribute('data-goto', target);
						edit.setAttribute('aria-label', 'Edit ' + title.toLowerCase());
						head.appendChild(edit);
						section.appendChild(head);
						reviewEl.appendChild(section);
						return section;
					}

					function review() {
						if (!reviewEl) return;
						reviewEl.innerHTML = '';

						var meals = reviewSection('Your meals', menuStep || 1);
						var list = el('ul', 'review-people');
						people.forEach(function(f, p) {
							var formula = config.formulas[f];
							var li = el('li', 'people-el');
							var head = el('p', 'el-head');
							head.appendChild(el('span', 'el-name', personLabel(p) + ' · ' + formula.name));
							head.appendChild(el('span', 'el-price', price(formula.price)));
							li.appendChild(head);
							if (courses.length) {
								var dishes = el('ul', 'el-dishes');
								formula.courses.forEach(function(c) {
									var dish = el('li', 'dish');
									dish.appendChild(el('span', 'dish-course', courses[c].name));
									dish.appendChild(el('span', 'dish-name', courses[c].dishes[choose(p, c)].name));
									dishes.appendChild(dish);
								});
								li.appendChild(dishes);
							}
							list.appendChild(li);
						});
						meals.appendChild(list);

						var details = reviewSection('Your details', detailsStep);
						var fields = el('dl', 'review-details');
						[['Name', 'order_name'], ['Email', 'order_email'], ['Phone', 'order_phone'], ['Notes', 'order_notes']].forEach(function(row) {
							var value = form.elements[row[1]].value.trim();
							if (!value) return;
							fields.appendChild(el('dt', 'details-label', row[0]));
							fields.appendChild(el('dd', 'details-value', value));
						});
						details.appendChild(fields);

						var sum = el('p', 'review-total');
						sum.appendChild(el('span', 'total-label', 'Total'));
						sum.appendChild(el('span', 'total-value cbo-title-3', price(total())));
						reviewEl.appendChild(sum);
					}

					/* ---------- Étapes ---------- */
					function update() {
						readPeople();
						buildMenu();
						ticket();
					}

					function updateButton() {
						if (step === menuStep && person < people.length - 1) {
							submitEl.textContent = 'Next: Person ' + (person + 2);
						} else if (step === detailsStep) {
							submitEl.textContent = 'Review my order';
						} else if (step < reviewStep) {
							submitEl.textContent = 'Continue';
						} else {
							submitEl.textContent = 'Send my order';
						}
					}

					// Sans JS, les étapes restent affichées les unes sous les autres et le formulaire s'envoie normalement
					function goTo(target, moveFocus) {
						step = target;
						reached = Math.max(reached, step);
						root.classList.add('order--stepped');
						progressEl.hidden = false;
						backEl.hidden = step === 1;

						if (step === reviewStep) review();
						each(panels, function(panel) {
							panel.hidden = parseInt(panel.getAttribute('data-order-panel'), 10) !== step;
						});
						each(progressEl.querySelectorAll('[data-order-goto]'), function(li) {
							var n = parseInt(li.getAttribute('data-order-goto'), 10);
							var button = li.querySelector('button');
							button.disabled = n > reached;
							li.classList.toggle('el--current', n === step);
							li.classList.toggle('el--done', n < step);
							if (n === step) {
								button.setAttribute('aria-current', 'step');
							} else {
								button.removeAttribute('aria-current');
							}
						});
						updateButton();
						setStatus('', false);

						if (moveFocus) scrollToForm();
					}

					function scrollToForm() {
						var heading = root.querySelector('[data-order-panel="' + step + '"] .step-legend');
						if (form.getBoundingClientRect().top < 0) {
							form.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
						}
						if (heading) heading.focus({ preventScroll: true });
					}

					function setStatus(message, isError) {
						statusEl.textContent = message;
						statusEl.classList.toggle('status--error', !!isError);
					}

					function validate() {
						var firstInvalid = null;
						each(form.querySelectorAll('input[required], textarea[required]'), function(field) {
							var valid = field.checkValidity();
							field.setAttribute('aria-invalid', valid ? 'false' : 'true');
							if (!valid && !firstInvalid) firstInvalid = field;
						});
						return firstInvalid;
					}

					function send() {
						submitEl.disabled = true;
						setStatus('Sending your order…', false);

						fetch(form.getAttribute('data-ajax'), { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
							.then(function(response) { return response.json(); })
							.then(function(json) {
								if (json && json.success) {
									form.hidden = true;
									doneEl.hidden = false;
									doneEl.focus();
									doneEl.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
								} else {
									setStatus((json && json.data && json.data.message) || 'Your order could not be sent. Please try again.', true);
									submitEl.disabled = false;
								}
							})
							.catch(function() {
								setStatus('Your order could not be sent. Please check your connection and try again.', true);
								submitEl.disabled = false;
							});
					}

					/* ---------- Événements ---------- */
					form.addEventListener('change', function(e) {
						var m = e.target.name && e.target.name.match(/^order_menu\[(\d+)\]\[(\d+)\]$/);
						if (m) {
							choose(m[1], m[2]);
							selection[m[1]][m[2]] = parseInt(e.target.value, 10);
						} else {
							update();
						}
					});
					form.addEventListener('input', function(e) {
						if (e.target.getAttribute('aria-invalid') === 'true' && e.target.checkValidity()) {
							e.target.setAttribute('aria-invalid', 'false');
						}
					});

					form.addEventListener('submit', function(e) {
						e.preventDefault();
						if (step === menuStep && person < people.length - 1) {
							showPerson(person + 1, false);
							scrollToForm();
						} else if (step === detailsStep) {
							var invalid = validate();
							if (invalid) {
								setStatus('Please fill in the highlighted fields.', true);
								invalid.focus();
								return;
							}
							goTo(reviewStep, true);
						} else if (step < reviewStep) {
							goTo(step + 1, true);
						} else {
							send();
						}
					});

					backEl.addEventListener('click', function() { goTo(step - 1, true); });
					each(progressEl.querySelectorAll('[data-order-goto]'), function(li) {
						li.querySelector('button').addEventListener('click', function() {
							goTo(parseInt(li.getAttribute('data-order-goto'), 10), true);
						});
					});
					if (reviewEl) {
						reviewEl.addEventListener('click', function(e) {
							var edit = e.target.closest('[data-goto]');
							if (edit) goTo(parseInt(edit.getAttribute('data-goto'), 10), true);
						});
					}
					if (menuEl) {
						peopleEl.addEventListener('click', function(e) {
							var tab = e.target.closest('.people-el');
							if (tab) showPerson(parseInt(tab.getAttribute('data-person'), 10), true);
						});
						menuEl.addEventListener('click', function(e) {
							var copy = e.target.closest('[data-copy]');
							if (copy) copyFirst(parseInt(copy.getAttribute('data-copy'), 10));
						});
					}

					update();
					goTo(1, false);
				});
			})();


			//////////////// FAQ (page complète) ////////////////
			(function() {
				var roots = document.querySelectorAll('[data-faq]');
				if (!roots.length) return;

				// Minuscules sans accents, caractère par caractère (garde l'alignement pour le surlignage)
				function normChar(c) {
					return c.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();
				}
				function normalize(str) {
					return Array.prototype.map.call(str, normChar).join('');
				}

				// Réécrit la question en entourant la 1re occurrence du terme d'un <mark>
				function highlight(el, text, query) {
					el.textContent = '';
					if (!query) { el.textContent = text; return; }

					var map = [], norm = '';
					Array.prototype.forEach.call(text, function(c, i) {
						var n = normChar(c);
						for (var k = 0; k < n.length; k++) map.push(i);
						norm += n;
					});

					var at = norm.indexOf(query);
					if (at === -1) { el.textContent = text; return; }

					var start = map[at];
					var end = map[at + query.length - 1] + 1;
					var mark = document.createElement('mark');
					mark.textContent = text.slice(start, end);
					el.appendChild(document.createTextNode(text.slice(0, start)));
					el.appendChild(mark);
					el.appendChild(document.createTextNode(text.slice(end)));
				}

				roots.forEach(function(root) {
					var search = root.querySelector('[data-faq-search]');
					var chips = root.querySelectorAll('[data-faq-chip]');
					var groups = root.querySelectorAll('[data-faq-group]');
					var status = root.querySelector('[data-faq-status]');
					var empty = root.querySelector('[data-faq-empty]');
					var state = { cat: 'all', query: '' };

					var items = Array.prototype.map.call(root.querySelectorAll('[data-faq-item]'), function(el) {
						var question = el.querySelector('[data-faq-question]');
						var answer = el.querySelector('[data-faq-answer]');

						// L'ouverture des questions est gérée par l'accordéon (part partagée)
						return {
							el: el,
							question: question,
							text: question.textContent.trim(),
							haystack: normalize(question.textContent + ' ' + (answer ? answer.textContent : ''))
						};
					});

					function apply() {
						var total = 0;

						groups.forEach(function(group) {
							var inCat = state.cat === 'all' || group.getAttribute('data-faq-group') === state.cat;
							var count = 0;

							items.forEach(function(item) {
								if (!group.contains(item.el)) return;
								var visible = inCat && (!state.query || item.haystack.indexOf(state.query) !== -1);
								item.el.hidden = !visible;
								highlight(item.question, item.text, visible ? state.query : '');
								if (visible) count++;
							});

							group.hidden = count === 0;
							total += count;
						});

						empty.hidden = total !== 0;

						// Ligne d'état optionnelle (nombre de résultats)
						if (status) {
							if (!state.query && state.cat === 'all') {
								status.textContent = '';
							} else {
								status.textContent = total === 0 ? 'No result' : total + (total > 1 ? ' questions' : ' question');
							}
						}
					}

					if (search) {
						search.addEventListener('input', function() {
							state.query = normalize(search.value.trim());
							apply();
						});
						search.addEventListener('keydown', function(e) {
							if (e.key === 'Escape') {
								search.value = '';
								state.query = '';
								apply();
							}
						});
					}

					chips.forEach(function(chip) {
						chip.addEventListener('click', function() {
							state.cat = chip.getAttribute('data-faq-chip');
							chips.forEach(function(other) {
								var active = other === chip;
								other.classList.toggle('el--active', active);
								other.setAttribute('aria-pressed', active ? 'true' : 'false');
							});
							apply();
						});
					});
				});
			})();


			/////////////////// SLIDER TESTIMONIALS ///////////////////
			$('.cbo-testimonials .testimonials-list').slick({
				arrows: false,
				dots: false,
				slidesToShow: 2,
				slidesToScroll: 1,
				autoplay:true,
				infinite: false,
				adaptiveHeight: true,
				responsive: [
					{
						breakpoint: 1024,
						settings: {
							dots: true,
							arrows: false,
							slidesToShow: 2,
							slidesToScroll: 2
						}
					},
					{
						breakpoint: 767,
						settings: {
							dots: true,
							arrows: false,
							slidesToShow: 1,
							slidesToScroll: 1
						}
					}
				]
			});


			/////////////////// SECTION TEXTPICTURE - EFFECTS ///////////////////
			document.addEventListener('scroll', function () {
				if (window.innerWidth < 1024) return;
				var section = document.querySelector('.cbo-textpicture');
				if (!section) return;
				var scrollY = window.scrollY;
				var windowHeight = window.innerHeight;
				var sectionTop = section.offsetTop;
				var sectionHeight = section.offsetHeight;

				// On déclenche l'effet 700px avant l'arrivée dans la section
				var triggerOffset = 700;

				// Si on est dans la zone d'activation
				if (scrollY + windowHeight > sectionTop - triggerOffset && scrollY < sectionTop + sectionHeight) {
					var relativeScroll = scrollY - (sectionTop - triggerOffset);
					var mainBlock = section.querySelector('.textpicture-main');
					if (mainBlock) {
						var offset = relativeScroll * 0.1;
						mainBlock.style.transform = 'translateY(' + offset + 'px)';
					}
					var secondary = section.querySelector('.textpicture-secondary img');
					if (secondary) {
						var rotateDeg = relativeScroll * 0.1;
						secondary.style.transform = 'rotate(' + rotateDeg + 'deg)';
					}
				}
			});
			

			/////////////////// SECTION BLOCS - EFFECTS ///////////////////
			document.addEventListener('scroll', function () {
				if (window.innerWidth < 1024) return;
				var section = document.querySelector('.cbo-blocs');
				if (!section) return;
				var scrollY = window.scrollY;
				var windowHeight = window.innerHeight;
				var sectionTop = section.offsetTop;
				var sectionHeight = section.offsetHeight;
				var triggerOffset = 700;

				// Si on est dans la zone d'activation
				if (scrollY + windowHeight > sectionTop - triggerOffset && scrollY < sectionTop + sectionHeight) {
					var relativeScroll = scrollY - (sectionTop - triggerOffset);
					var mainBlock = section.querySelector('.blocs-apple');
					if (mainBlock) {
						var offset = relativeScroll * 0.1;
						mainBlock.style.transform = 'translateY(' + offset + 'px)';
					}
				}
			});


			//////////////// SCROLL ANIMATIONS ////////////////
			var scroll = window.requestAnimationFrame || function(callback){ window.setTimeout(callback, 1000/60)};
			var elementsToShow = document.querySelectorAll('.slide-up, .slide-up, .slide-right, .slide-left, .scale-up, .scale-down'); 
			function loop() {
				Array.prototype.forEach.call(elementsToShow, function(element){
					if (isElementInViewport(element)) {
						element.classList.add('anim-scroll');
					} else {
						element.classList.remove('anim-scroll');
					}
				});
				scroll(loop);
			}	
			loop();
			function isElementInViewport(el) {
				if (typeof jQuery === "function" && el instanceof jQuery) {
					el = el[0];
				}
				var rect = el.getBoundingClientRect();
				return (
					(rect.top <= 0&& rect.bottom >= 0)||(rect.bottom >= (window.innerHeight || document.documentElement.clientHeight) && rect.top <= (window.innerHeight || document.documentElement.clientHeight))||(rect.top >= 0 && rect.bottom <= (window.innerHeight || document.documentElement.clientHeight))
				);
			}
		},
			
		onload : function(){},
		onresize : function(){},
		onscroll : function(){},
	};
	$(document).ready( function(){
		Master.onready();
	});

})(jQuery);