<!-- Block: <?= $bUID; ?>, template: <?= $block["template"]; ?> -- START -->
<style>
#<?= $bUID; ?> {
	position: relative; 
	background-size: cover !important; 
	background-position: center !important; 
	height: 100vh;
	&::before { 
		content:'';
		<?= $fade_style ?> 
		position: absolute;
		width: 100%; 
		height: calc(100% - 100px);
		z-index: 1;
		
	}
	& .block {
		/* max-width: 2700px; */
		position: relative;
		z-index: 1;
		display: flex;
		flex-direction: column;
		
	}
	& .title {
		margin-top: 25vh;
		padding-left: clamp(0px, 8vw, 50px);
        padding-right: clamp(0px, 8vw, 50px);
		& h2 { 
			/* font-size: <?= $bender_settings["size"]["title"] ?>; */
			font-size: clamp(30px, 13vw, 120px);
			/* font-size: 2.8vw; */
			color: <?= $title_color ?>; 
			/* margin-top: 20px; 
			margin-bottom: 20px;  */
			font-weight: normal;
		}
		& .text {
			font-size: clamp(18px, 4.2vw, 54px);
		}
	}
	& .menu {
		margin-top: 4vh;
		padding-left: clamp(0px, 8vw, 50px);
        padding-right: clamp(0px, 8vw, 50px);
		& .button {
			background: <?= $bender_settings["colors"]["button"]["bg"] ?>;
			color:  <?= $bender_settings["colors"]["button"]["text"] ?>;
            width: 150px;
            text-align: center;
            padding: 10px;
            border-radius: 10px;
		}
	}
	& .content { 
		display: flex; gap: 20px; 
		/* margin-top: 60%; */
		flex-wrap: wrap; 
		top: 60%;
		/* position: absolute; */
		width: 100%;
		margin-top: 10vh;
		
		& .item { 
			display: flex; 
			justify-content: center; 
			align-items: center; 
			height: 100%; 
			flex-direction: column; 
			flex: 1 1 0; 
			min-width: 150px; 
			& .num { 
				font-size: clamp(70px, 10vw, 120px); 
				line-height: 120px; 
				font-weight: 400; 
				text-align: center; 
				padding-top: 10px; 
				margin: 0px;
				display: flex;
                   flex-direction: row;
			}
			& .name {
				font-size: clamp(18px, 3vw, 30px); 
				line-height: 40px; 
				font-weight: 400; 
				text-transform: uppercase; 
				margin: 0px; 
				text-align: center;
			}
			& .text {
				text-align: center; 
				padding-top: 10px; 
				margin: 0px; 
				text-align: center;
			}
		}
	}
}


/* Mobile breakpoint */
@media (max-width: 1000px) {
	.nums1_item {flex: 1 1 calc(50% - 10px);}
}
@media (max-width: 550px) {
	#<?= $bUID; ?> {
		& .title {
			margin-top: 10vh;
		}
		& .menu {
			margin-top: 4vh;
		}
		& .content { 
			margin-top: 3vh;
		}			
	}
}

</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
  // Функция анимации счета
  function animateValue(element, start, end, duration) {
    let startTimestamp = null;
    const step = (timestamp) => {
      if (!startTimestamp) startTimestamp = timestamp;
      const progress = Math.min((timestamp - startTimestamp) / duration, 1);
      const value = Math.floor(progress * (end - start) + start);
      element.textContent = value;
      if (progress < 1) {
        window.requestAnimationFrame(step);
      } else {
        element.textContent = end; // Убедимся, что итоговое значение точное
      }
    };
    window.requestAnimationFrame(step);
  }

  // Найдём все элементы с id вида <?= $bUID; ?>-val*
  const numberElements = document.querySelectorAll('[id^="<?= $bUID; ?>-val"]');

  // Создадим IntersectionObserver
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const el = entry.target;
        // Если может быть нецелое число (например, 12.5) - замените parseInt на parseFloat и Math.floor на toFixed(1) или просто уберите округление.
		const finalValue = parseInt(el.textContent.trim(), 10);
        if (!isNaN(finalValue) && !el.hasAttribute('data-animated')) {
          el.setAttribute('data-animated', 'true');
          animateValue(el, 0, finalValue, 1500); // 1.5 секунды
        }
        observer.unobserve(el); // Опционально: отключить после первого срабатывания
      }
    });
  }, {
    threshold: 0.1 // Запускать, когда 10% элемента видно
  });

  // Наблюдаем за каждым элементом
  numberElements.forEach(el => {
    observer.observe(el);
  });
});
</script>

<div id="<?= $bUID; ?>" class="wide" style="<?= $block["bg_style"] ?>" >
		<div class="nowide block">
			<div class="title">
				<span class="text"><?= $block["text"] ?></span>
				<h2 class="<?= $block["title-effect"]["style"] ?>" <?= $block["title-effect"]["data"] ?>>
					<?= $block["title"] ?>
				</h2>
			</div>		
			<div class="menu">
				<?php foreach ($block["menu"] as $key => $item ): ?>
					<?php $item["link"]["val"] = ($item["type"] == "page") ? $item["link"]["page"] : $item["link"]["custom"]; ?>
					<div class="button">
						<?= $item["name"]; ?>
						<?= $item["link"]["val"]; ?>
					</div>
				<?php endforeach ?>
			</div>
			<div class="content">
				<?php 
					$i = 0;
					foreach ($block['items'] as $item): 
				?>
					<div class="item">
						<p class="num font-num">
							<span>
							<?= htmlspecialchars(preg_replace('/\d/', '', $item["num"])); ?>
							</span>
							<span id="<?= $bUID; ?>-val<?= $i ?>">
								<?= preg_replace('/[^0-9]/', '', $item["num"]); ?>
							</span>
						</p>
						<p class="name font-title"><?= $item["name"] ?></p>
						<p class="text font-text"><?= $item["text"] ?></p>
					</div>
				<?php 
					$i++;
					endforeach; 
				?>
			</div>
		
		</div>
</div>

<?php
//echo "<pre>"; var_dump($block); echo "</pre>";
//echo "<pre>"; var_dump($bender_settings["colors"]); echo "</pre>";

		//if (is_array($header)) { echo "AAAAAAAAAAAAA";}
?>
<!-- Block: <?= $bUID; ?>, template: <?= $block["template"]; ?> -- END -->