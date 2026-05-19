<!-- Block: <?= $bUID; ?>, template: <?= $block["template"]; ?> -- START -->
<style>
#<?= $bUID; ?> { 
	position: relative; 
	background-size: cover !important; 
	background-position: center !important; 
	height: fit-content;
	
	& .fade { 
		<?= $fade_style ?> 
		width: 100%; 
		height: 100%; 
	}	
	& .title {
		display:flex; 
		gap:20px;
		padding-left:clamp(0px, 3vw, 50px); 
		padding-right:clamp(0px, 3vw, 50px); 
		position: relative;
        z-index: 2;
		width: 90%;
		
		& h2 { 
			font-size: <?= $bender_settings["size"]["title"] ?>; 
			color: <?= $title_color ?>; 
			margin-top: 20px; 
			margin-bottom: 20px; 
			font-weight: normal; 
		}
		& .text { 
			font-size: 18px; 
			line-height: 32px; 
		}
	}
	& .content {
		height: 80vh;
		display: flex;
		flex-direction: row;
		position: relative;
        z-index: 2;
		
		& .active {
			/* width: 50%; */
			width: var(--active-width, 50vw);
			filter: opacity(0.9);
			transition: 0.5s ease;
			
			& .link {
				display: flex;
				position: relative;
				align-items: flex-end;
				& .label {
					margin-bottom: 10%;
					margin-left: 5%;
					display: flex;
					flex-direction: column;
					gap: 15px;
					width: 100%;
					
					& .name {
						text-shadow: 
							0 2px 4px rgba(0,0,0,0.8),
							0 0 1px rgba(0,0,0,0.6);
						-webkit-text-stroke: 0.3px rgba(0,0,0,0.2);

					}
					& .desc {
						text-shadow: 
							0 1px 3px rgba(0,0,0,0.7),
							0 0 1px rgba(0,0,0,0.5);
						-webkit-text-stroke: 0.2px rgba(0,0,0,0.15);
					}
				}
			}
		}
		& .inactive {
			/* width: calc(50% / 3); */
			width: var(--inactive-width, calc(50% / 3));
			position: relative;
			/* filter: grayscale(1); */ 
			/* filter: grayscale(1) opacity(0.8); */
			/* filter: grayscale(0.5) brightness(0.95) hue-rotate(190deg) saturate(0.8) opacity(0.9); */
			/* filter: sepia(0.4) hue-rotate(185deg) saturate(0.95) brightness(1.05) opacity(0.8); */
			/* filter: sepia(0.5) hue-rotate(180deg) saturate(0.85) brightness(0.95) opacity(0.85); */
			filter: grayscale(1) brightness(0.92) contrast(1.05) opacity(0.85);
			transition: 0.5s ease;

			&:hover {
				filter: grayscale(0) brightness(1) contrast(1) opacity(1);
			}
			/* затенение для inactive */
			&::after {
				content: '';
				position: absolute;
				top: 0;
				left: 0;
				width: 100%;
				height: 100%;
				/* background: rgba(140, 200, 255, 0.25); */
				/* background: rgba(110, 145, 180, 0.35); */
				z-index: 2;
				pointer-events: none;
				transition: opacity 0.5s ease;
				
			}
			/* Плавное исчезновение затенения при наведении */
			&:hover::after {
				opacity: 0;
				transition: opacity 0.5s ease;
			}			
			
			& .link {
				position: relative;
				display: block;
				
				
				& .label {
					position: absolute;
					width: 100%; 
					height: 100%; 					

					& .name {
						position: static;
						transform: rotate(-90deg);
						transform-origin: center center;
						white-space: nowrap;
						/* Центрирование после поворота */
						position: absolute;
						top: 45%;
						left: 50%;
						transform: translate(-50%, 50%) rotate(-90deg);
						width: auto;
						min-width: max-content;
						text-shadow: 
							0 2px 4px rgba(0,0,0,0.8),
							0 0 1px rgba(0,0,0,0.6);
						-webkit-text-stroke: 0.3px rgba(0,0,0,0.2);
					}
					& .desc {
						display: none;
					}
				}
			}
		}
		& .item {
			background-size: cover !important; 
			background-position: center !important; 
			position: relative;
			&::before {
				content: '';
				position: absolute;
				top: 0;
				left: 0;
				width: 100%;
				height: 100%;
				/* background-color: rgba(0, 0, 0, 0.1); */
				z-index: 1;
				pointer-events: none;
			}				
			& .link {
				height: 100%;
				width: 100%; 
				z-index: 2;
				text-decoration: none;
				white-space: nowrap;
				overflow: hidden;
				
				& .label {
					color: <?= $bender_settings["colors"]["link"]["color"] ?>;
					text-decoration: none;
					& .name {
						font-size: clamp(32px, 3vw, 40px);
						font-weight: 400;
						text-transform: uppercase;
						text-shadow: 
							0 2px 4px rgba(0,0,0,0.8),
							0 0 1px rgba(0,0,0,0.6);
						-webkit-text-stroke: 0.3px rgba(0,0,0,0.2);
					}
					& .desc {
						text-shadow: 
							0 1px 3px rgba(0,0,0,0.7),
							0 0 1px rgba(0,0,0,0.5);
						-webkit-text-stroke: 0.2px rgba(0,0,0,0.15);
					}
				}
			}
		}
	}
}

/* Mobile breakpoint */
@media (max-width: 1200px) {
	#<?= $bUID; ?> { 

	}
}

@media (max-width: 900px) {
	#<?= $bUID; ?> { 
		& .active {
			/* width: calc(70%); */
			width: var(--active-width-mobile, 70vw);
			& .link {
					white-space: break-spaces !important;
					& .label {
						/* width: calc(var(--active-width-mobile, 70vw) - 10px); */
						width: 95% !important;
						& .name {
							font-size: clamp(21px, 4.8vw, 38px) !important;
						}
					}
				}
		}

		& .inactive {
			/* width: calc(30% / 3); */
			width: var(--inactive-width-mobile, 10vw
		}

		
	}
}
@media (max-width: 350px) {
	#<?= $bUID; ?> { 

	}
}


</style>

<div id="<?= $bUID; ?>" class="wide" style="<?= $block["bg_style"] ?>" data-auto-rotate="true" data-rotate-interval="2000">
	<div class="fade">
		<div class="title nowide">
			<h2 class="<?= $block["title-effect"]["style"] ?>" <?= $block["title-effect"]["data"] ?>><?= $block['title'] ?></h2>
			<p class="text"><?= $block['text'] ?></p>
		</div>
		<div class="content">
			<?php foreach ( $block["items"] as $key => $item ): ?>
				<div class="item <?= ($key == 0) ? "active" : "inactive"; ?>" 
					style="background:url('<?= $item["bg"]["img"]; ?>');" 
					data-idx="<?= $key ?>">
					<div class="img_border w100h100p">
						<a href="<?= $item["link"]["page"]; ?>" class="link">
							<div class="label">
								<h3 class="name"><?= $item["name"]; ?></h3>
								<span class="desc"><?= $item["description"]; ?></span>
							</div>
						</a>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<script>

(function() {
	const container = document.querySelector('#<?= $bUID; ?>');
	if (!container) return;
	
	const items = container.querySelectorAll('.content .item');
	if (items.length <= 1) return;
	
	let currentIndex = 0;
	let rotationTimer = null;
	const rotateInterval = parseInt(container.dataset.rotateInterval) || 2000;
	
	// Расчёт и установка ширин в пикселях
	function updateWidths() {
		const vw = window.innerWidth;
		const root = container;
		
		if (vw <= 900) {
			// Мобильные пропорции: active 70%, inactive 10%
			root.style.setProperty('--active-width-mobile', (vw * 0.7) + 'px');
			root.style.setProperty('--inactive-width-mobile', (vw * 0.1) + 'px');
		} else {
			// Десктоп: active 50%, inactive ~16.67%
			root.style.setProperty('--active-width', (vw * 0.5) + 'px');
			root.style.setProperty('--inactive-width', (vw * 0.5 / 3) + 'px');
		}
	}
	
	// Функция активации элемента по индексу
	function activateItem(index) {
		items.forEach((item, i) => {
			if (i === index) {
				item.classList.remove('inactive');
				item.classList.add('active');
			} else {
				item.classList.remove('active');
				item.classList.add('inactive');
			}
		});
		currentIndex = index;
	}
	
	// 2. Обработка наведения: смена active/inactive при ховере
	items.forEach((item, index) => {
		item.addEventListener('mouseenter', function() {
			if (this.classList.contains('inactive')) {
				// Пауза авторотации при взаимодействии пользователя
				if (rotationTimer) {
					clearInterval(rotationTimer);
					rotationTimer = null;
				}
				activateItem(index);
			}
		});
		
		item.addEventListener('mouseleave', function() {
			// Возобновление авторотации после ухода мыши (если включена)
			if (container.dataset.autoRotate === 'true' && !rotationTimer) {
				startRotation();
			}
		});
	});
	
	
	// 3. Авторотация каждые 2 секунды
	function startRotation() {
		if (rotationTimer) return;
		
		rotationTimer = setInterval(() => {
			const nextIndex = (currentIndex + 1) % items.length;
			activateItem(nextIndex);
		}, rotateInterval);
	}
	
	// Инициализация
	updateWidths();
	window.addEventListener('resize', () => {
		// Дебаунс для производительности
		clearTimeout(window._resizeTimer);
		window._resizeTimer = setTimeout(updateWidths, 100);
	});
	
	// Инициализация
	if (container.dataset.autoRotate === 'true') {
		startRotation();
	}
})();

</script>

<?php
//echo "<pre>block:"; var_dump($block); echo "</pre>";
//echo "<pre>bender_settings:"; var_dump($bender_settings["colors"]); echo "</pre>";

?>
<!-- Block: <?= $bUID; ?>, template: <?= $block["template"]; ?> -- END -->