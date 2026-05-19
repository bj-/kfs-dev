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
		position: absolute;
        z-index: 5;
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

		/* map */
		& .map { 
			width: 100%; position: relative; 
			& .img { 
				width: 100%; 
				/* border-radius: 60px 0 60px 0; */
			}
			& .map-animation {
				position: absolute; left: 0; top: 0;
			}
			& .poi { 
				width: 100%; height: 100%; position: absolute; top: 0; left: 0;
				& .poi-ico {
						background: none; 
						border: 1px solid #000; 
						box-shadow: 2px 2px #000; 
						position: absolute; 
						cursor: pointer; 
						border-radius: 20px;
						max-width: 60px;
						transition: transform 0.25s ease, box-shadow 0.25s ease;
						will-change: transform;
						
						/* Показ текста при наведении на иконку */
						&:hover + .poi-name {
							opacity: 1;
							visibility: visible;
							pointer-events: auto;
						}
						&:hover {
							transform: scale(1.15);
							box-shadow: 0 4px 10px rgba(0, 0, 0, 0.35);
							z-index: 15;
						}
					}
				& .poi-name	{
					background: rgba(7, 15, 31, 0.85); 
					position: absolute; 
					
					/* анимация появление подписей к POI */
					/* Плавное появление текста точек интереса */
					opacity: 0; 
					visibility: hidden; 
					/* Полное скрытие для доступности и производительности */
					transition: opacity 0.35s ease, visibility 0.35s ease;
					pointer-events: none;
					color: #fefff2;
					padding: 6px 12px;
					border-radius: 8px;
					white-space: nowrap;
					z-index: 20;
					font-size: 16px;
					line-height: 1.3;
					box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
				}
			}
		}
	}
}

/* Mobile breakpoint */
@media (max-width: 1000px) {
	#<?= $bUID; ?> { 

	}
}
</style>

<div id="<?= $bUID; ?>" class="wide" style="<?= $block["bg_style"] ?>">
	<div class="fade">
		<div class="title nowide">
			<h2 class="<?= $block["title-effect"]["style"] ?>" <?= $block["title-effect"]["data"] ?>><?= $block['title'] ?></h2>
			<p class="text"><?= $block['text'] ?></p>
		</div>
		<div class="content">
			<div class="map">
				<img class="img" src="<?= $block["map"] ?>" />
				<img class="map-animation" src="<?= $block["animation"] ?>" />
				<div class="poi">
					<?php foreach ($block["poi"] as $key => $item): ?>
						<img id="<?= $bUID ?>-img-<?= $key ?>" class="poi-ico" style="top:<?= $item["ico_pos_y"] ?>%; left:<?= $item["ico_pos_x"] ?>%;" src="<?= $item["icon"] ?>" />
						<span id="<?= $bUID ?>-text-<?= $key ?>" class="poi-name" style="top:<?= $item["name_pos_y"] ?>%; left:<?= $item["name_pos_x"] ?>%;"><?= $item["name"] ?></span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</div>

<?php
//echo "<pre>"; var_dump($block); echo "</pre>";
//if (is_array($header)) { echo "AAAAAAAAAAAAA";}
?>
<!-- Block: <?= $bUID; ?>, template: <?= $block["template"]; ?> -- END -->