<!-- Block: <?= $bUID; ?>, template: <?= $block["template"]; ?> -- START -->

<?php



/**
 * Собирает данные для фильтров из массива элементов
 * 
 * @param array $items Массив элементов с ключом ["filter"] внутри каждого
 * @return array Массив фильтров в формате:
 *               [key]["val"] - уникальные значения,
 *               [key]["min"] - минимальное числовое значение,
 *               [key]["max"] - максимальное числовое значение
 */
function bender_filterdata(array $items): array
{
    $filters = [];
    
    foreach ($items as $item) {
        if (empty($item["filter"]) || !is_array($item["filter"])) {
            continue;
        }
        
        foreach ($item["filter"] as $filter) {
            if (empty($filter["key"]) || empty($filter["value"])) {
                continue;
            }
            
            $key = $filter["key"];
            $value = $filter["value"];
            $type = $value["type"] ?? '';
            
            // Тип "val" — сбор уникальных строковых значений
            if ($type === 'val' && !empty($value["val"])) {
                if (!isset($filters[$key]["val"])) {
                    $filters[$key]["val"] = [];
                }
                if (!in_array($value["val"], $filters[$key]["val"], true)) {
                    $filters[$key]["val"][] = $value["val"];
                }
            } 
            // Тип "minmax" — поиск глобальных мин/макс
            elseif ($type === 'minmax') {
                if (isset($value["min"]) && $value["min"] !== '' && is_numeric($value["min"])) {
                    $min = (float)$value["min"];
                    if (!isset($filters[$key]["min"]) || $min < $filters[$key]["min"]) {
                        $filters[$key]["min"] = $min;
                    }
                }
                if (isset($value["max"]) && $value["max"] !== '' && is_numeric($value["max"])) {
                    $max = (float)$value["max"];
                    if (!isset($filters[$key]["max"]) || $max > $filters[$key]["max"]) {
                        $filters[$key]["max"] = $max;
                    }
                }
            }
        }
    }
    
    return $filters;
}

$block["filters"] = bender_filterdata($block["items"]);
?>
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
		margin-left:clamp(0px, 3vw, 50px); 
		margin-right:clamp(0px, 3vw, 50px); 
		background-size: cover !important; 
		background-position: center !important; 
		/* height: clamp(200px, 33vw, 500px); */
		align-items: center;
		position: relative;

		&::before {
			content: '';
			position: absolute;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			/* background-color: rgba(0, 0, 0, 0.3); */
			<?= $fade_style ?> 
			padding-top: unset;
			padding-bottom: unset;
			z-index: 1;
			pointer-events: none;
		}
		
		& h2, 
		& .text {
			position: relative;
			z-index: 2;
		}
		
		& h2 { 
			/* font-size: <?= $bender_settings["size"]["title"] ?>;  */
			font-size: clamp(20px, 8vw, 85px);
			color: <?= $title_color ?>; 
			margin-top: 20px; 
			margin-bottom: 20px; 
			font-weight: normal; 
			/* text-align: center; */
			width: 100%;
			font-weight: 400;
		}
		& .text { 
			font-size: 18px; 
			line-height: 32px; 
		}
	}
	& .filter {
		display: flex;
		flex-direction: column;
		gap: 20px;
		margin-left: clamp(0px, 3vw, 50px);
		margin-right: clamp(0px, 3vw, 50px);
		margin-bottom: 60px;

		& .status {
			display: flex;
			/* flex-direction: row; */
			flex-wrap: wrap;
			gap: 40px;
			font-size: 28px;
			
			& .active {
				font-weight: bold;
			}
			& .actual {
				cursor: pointer;
			}
			& .done {
				cursor: pointer;
			}
		}
		& .parameters-bar {
			display: flex;
			flex-direction: row;
			flex-wrap: wrap;
			gap: 40px;
			justify-content: space-between;
			
			& .parameters {
				display: flex;
				/* flex-direction: row; */
				flex-wrap: wrap;
				gap: 40px;
				font-size: 16px;
				
				& .parameter {
					display: flex;
					flex-direction: column;
					gap: 10px;
					
					& .name {
					}
					& .val {
						display: flex;
						flex-direction: row;
						gap: 10px;
						
						& input, & select, & option {
							background: transparent;
							border: 1px solid #fff;
							border-radius: 10px;
							color: #fff;
							padding: 10px 20px;
							font-size: 20px;
						}
						& option {
							background: <?= $bender_settings["colors"]["site"]["bg"] ?>;
						}
						& .district {
							width: 250px;
						}
						& .square {
							width: 55px;
						}
						& .price {
							width: 120px;
						}
					}
				}
				& .buttons {
					display: flex;
					align-items: end;
					
					& .button {
						background: <?= $bender_settings["colors"]["button"]["bg"] ?>;
						color: <?= $bender_settings["colors"]["button"]["text"] ?>;
						padding: 10px;
						border-radius: 10px;
						height: fit-content;
						font-size: 20px;
						padding: 10px 50px;
						cursor: pointer;
					}
				}
				
			}



			& .map {
				display: flex;
				align-items: end;
				
				& .button {
					background: transparent; /* <?= $bender_settings["colors"]["button"]["bg"] ?>; */
					color: #fff; /* <?= $bender_settings["colors"]["button"]["text"] ?>; */
					padding: 10px;
					border-radius: 10px;
					height: fit-content;
					width: max-content;
					font-size: 20px;
					padding: 10px 50px;
					border: 1px solid #fff;
					cursor: pointer;
				}
			}
		}
	}
	& .content {
		padding-left:clamp(0px, 3vw, 50px); 
		padding-right:clamp(0px, 3vw, 50px); 
		display:flex; 
		flex-direction: column;
		gap: 0px;
		& .actual {
			display: flex;
			flex-direction: column;
			& .item:nth-child(odd) {
				flex-direction: row-reverse;
				
				& .desc {
					& .text {
						margin: 20px 0px 20px 0px;
						margin-left: clamp(20px, 1.7vw, 30px);
					}
				}
			}
			& .item:nth-child(even) {
				flex-direction: row;
				& .desc {
					& .text {
						margin: 20px 0px 20px 0px;
						margin-right: clamp(20px, 1.7vw, 30px);;
					}
				}
			}
			& .item {
				display: flex;
				gap: 0px;
				/* height: clamp(200px, 27vw, 450px); */
				height: fit-content;

				& .desc {
					display: flex;
					align-items: center;
					width: 45%;
					
					& .text {
						display: flex;
						flex-direction: column;
						line-height: clamp(20px, 2vw, 28px);
						gap: 30px;
						
						& .project-title {
							font-size: clamp(30px, 5vw, 60px);
							line-height: normal;
							font-weight: normal;

							& .link {
								text-decoration: none;
								color: <?= $bender_settings["colors"]["link"]["color"] ?>;
							}
						}
						& .project-desc {
							/* text-align: justify; */
						}
						
						& .goals {
							display: flex;
							flex-direction: column;
							align-items: baseline;
							gap: 5px;
							
							& .item {
								& .text {
									margin: 0;
								}
							}
						}
						& .result {
							display: flex;
							flex-direction: row;
							gap: clamp(10px, 6vw, 60px);
							margin-left: clamp(0px, 2vw, 20px);;
							& .item {
								display: flex;
								flex-direction: column;
								align-items: center;
								& .ico {
									width: 50px;
									filter: grayscale(1) invert(1);
								}
								& .text {
									margin: 0px;
									margin-top: 15px;
								}
							}
						}
					}
				}

				& .gallery {
					width: 55%;
					aspect-ratio: 16 / 9;
					/* height: fit-content; */
					min-height: 100%;
					
					& .f-carousel {
						height:100%;
						& .f-carousel__slide {
							background-size: cover !important; 
							background-position: center !important; 
						}

						  --f-arrow-pos: 10px;

						  --f-arrow-width: 45px;
						  --f-arrow-height: 45px;

						  --f-arrow-svg-width: 20px;
						  --f-arrow-svg-height: 20px;
						  --f-arrow-svg-stroke-width: 5;

						  --f-arrow-color: #475569;
						  --f-arrow-shadow: 0 6px 12px -2px rgb(50 50 93 / 25%), 0 3px 7px -3px rgb(0 0
								  0 / 30%);

						  --f-arrow-border-radius: 50%;
						  --f-arrow-bg: rgba(255, 255, 255, 0.5); /* #fff; */
						  --f-arrow-hover-bg: #f9f9f9;
						  --f-arrow-active-bg: #f0f0f0;
			  
			  


					}
				}
			}
			& .gallery {
			}
		}
		& .done {
			display: flex;
			flex-direction: column;
			gap: 20px;
			
			& .item {
				background-size: cover !important; 
				background-position: center !important; 
			}
			
			& .row {
				display: flex;
				flex-direction: row;
				justify-content: space-between;
				gap: 20px;
				
				
				& .item {
					width: calc(33% - 10px);
					height: 460px;
					position: relative;
					
					&::before {
						content: '';
						position: absolute;
						top: 0;
						left: 0;
						width: 100%;
						height: 100%;
						background-color: rgba(0, 0, 0, 0.3);
						padding-top: unset;
						padding-bottom: unset;
						z-index: 1;
						pointer-events: none;						
					}
					& .desc {
						position: relative;
						margin: 20px;
						z-index: 5;
						display: flex;
						flex-direction: column;
						gap: 20px;
						justify-content: space-between;
                        height: calc(100% - 40px);
						
						& .name {
							display: flex;
							flex-direction: row;
							gap: 10px;
							justify-content: space-between;
							
							& .project-title {
								font-size: clamp(28px, 2.3vw, 40px);
								
								& .link {
									text-decoration: none;
									color: <?= $bender_settings["colors"]["link"]["color"] ?>;
									font-weight: normal;
								}
								
								
							}
							& .date {
								display: flex;
								gap: 5px;
								flex-wrap: wrap;
								align-items: center;
								text-align: right;
								justify-content: flex-end;
								
							}
						}
						& .project-desc {
							line-height: 30px;
						}
						& .goals {
							display: flex;
							flex-direction: column;
							gap: 10px;
							
							& .goals-item {
								height: fit-content;
								
								& .text {
								}
							}
						}
						& .result {
							position: relative;
							display: flex;
							flex-direction: row;
							justify-content: space-between;
							/* width: 70%; */
							text-align: center;
							margin: 20px auto;  
							gap: clamp(30px, 4.5vw, 80px);
                            width: fit-content;
							
							& .result-item {
								height: fit-content;
								
								& .ico {
									width: 64px;
									filter: grayscale(1) invert(1);
								}
								& .text {
								}
							}
						}
					}
				}
			}
			& .grid {
				position: relative;
				display: flex;
				flex-wrap: wrap;
				justify-content: space-between;
				gap: 20px;
				
				& .item {
                    position: relative;
					width: calc(25% - 56px);
                    height: 303px;
                    display: flex;
                    flex-direction: column;
                    margin-top: auto;
                    justify-content: flex-end;
                    padding: 20px;
					gap: 20px;

					&::before {
						content: '';
						position: absolute;
						top: 0;
						left: 0;
						width: 100%;
						height: 100%;
						background-color: rgba(0, 0, 0, 0.3);
						padding-top: unset;
						padding-bottom: unset;
						z-index: 1;
						pointer-events: none;						
					}
					& .text {
						position: relative;
						z-index: 1;
						display: flex;
						flex-direction: column;
						gap: 20px;
						
						& .project-title {
							font-size: 24px;
							
							& .link {
								text-decoration: none;
								color: var(--b-link-color);
								font-weight: bold;
							}
						}
						& .project-desc {
						}
						& .result {
							position: relative;
							display: none;
							flex-direction: row;
							justify-content: space-between;
							/* width: 70%; */
							text-align: center;
							margin: 20px auto;  
							gap: clamp(30px, 4.5vw, 80px);
                            width: fit-content;
							
							& .result-item {
								height: fit-content;
								
								& .ico {
									width: 64px;
									filter: grayscale(1) invert(1);
								}
								& .text {
								}
							}
						}
						& .date {
							
						}
					}
				}
				& .hidden_item {
					display: none;
				}
				
			}
		}
		& .map {
			position: relative;
			width: 100%;
			display: none;
			
			
			& .map-bg {
				width: 100%;
			}
			& .map-animation {
				position: absolute;
				left: 0;
				top: 0;
			}			
			& .poi {
				width: 100%;
				height: 100%;
				position: absolute;
				top: 0;
				left: 0;
				& .poi-ico {
					position: absolute;
					background: none; 
					border: 1px solid #000; 
					box-shadow: 2px 2px #000; 
					cursor: pointer; 
					border-radius: 20px;
				}
				& .poi-name	{
					background: rgba(7, 15, 31, 0.85); 
					position: absolute; 
					& .logo {
						filter: grayscale(1) contrast(1) invert(1);
					}
				}
				/* анимация появление подписей к POI */
				/* Плавное появление текста точек интереса */
				& .poi-name { 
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
				/* Показ текста при наведении на иконку ИЛИ на сам текст */
				& .poi-ico:hover + .poi-name,
				& .poi-name:hover {
					opacity: 1;
					visibility: visible;
					pointer-events: auto;
				}
				/* Дополнительно: улучшение внешнего вида иконок при наведении */
				& .poi-ico {
					transition: transform 0.25s ease, box-shadow 0.25s ease;
					will-change: transform;
				}
				& .poi-ico:hover {
					transform: scale(1.15);
					box-shadow: 0 4px 10px rgba(0, 0, 0, 0.35);
					z-index: 15;
				}	
			}
		}
	}

	--b-link-color: <?= $bender_settings["colors"]["link"]["color"] ?>;
}

	






/* Mobile breakpoint */
@media (max-width: 1200px) {
	#<?= $bUID; ?> { 
		& .content {
			& .done {
				& .row {
					display: none;
				}
				& .grid {
					& .hidden_item {
						display: flex;
					}
					& .item {
						width: calc(50% - 56px);
						& .text {
							& .result {
							display: flex;
							margin: 0px auto;
							gap: clamp(30px, 6.9vw, 80px);
							}
						}
					}
				}
			}
		}
	}
}

@media (max-width: 900px) {
	#<?= $bUID; ?> { 
		& .title {
			margin-left:clamp(0px, 3vw, 50px); 
			margin-right:clamp(0px, 3vw, 50px); 
		}
		& .content {
			padding-left:clamp(0px, 3vw, 50px); 
			padding-right:clamp(0px, 3vw, 50px); 
			display:flex; 
			flex-direction: column;
			gap: 50px;
			
			& .item {
				gap: 20px;
				& .desc {
					width: 100%;
					/* min-height: clamp(200px, 35vw, 300px); */
					& .text {
						margin-right: unset !important;
						margin-left: unset !important;
					}
				}
				& .gallery {
					width: 100%;
				}
			}
			
			& .item:nth-child(odd) {
				flex-direction: column;
					
			}
			& .item:nth-child(even) {
				flex-direction: column;
			}

			& .done {
				& .row {
					
				}
				& .grid {
					& .item {
						& .text {
							& .result {
							
							}
						}
					}
				}
			}
		}
	}
}


@media (max-width: 769px) {
	#<?= $bUID; ?> { 
		& .content {
			& .done {
				& .grid {

					& .item {
						width: 100%;
						& .text {
							& .result {
							gap: clamp(30px, 11vw, 80px);
							}
						}					}
				}
			}
		}
	}
}

</style>


<div id="<?= $bUID; ?>" class="nowide" style="">
	<div class="fade">
		<div class="title" style="<?= $block["bg_style"] ?>">
			<h2 class="<?= $block["title-effect"]["style"] ?>" <?= $block["title-effect"]["data"] ?>><?= $block['title'] ?></h2>
			<!--p class="text"><?= $block['text'] ?></p-->
		</div>
		<?php if ($block["filter"]): ?>
		<div id="filter" class="filter">
			<div id="status" class="status">
				<div id="actual" class="actual">В продаже</div>
				<div id="done" class="done">Завершенные</div>
			</div>
			<div class="parameters-bar">
				<div id="parameters" class="parameters">
					<div class="parameter">
						<div class="name">
							Район
						</div>
						<div class="val">
							<select id="district" class="district" placeholder="Район" />
								<option value="any">Любой</option>';
								<?php
									foreach ( $block["filters"]["district"]["val"] as $key => $item ) {
										echo '<option value="'.$item.'">' . $item . '</option>';
									}
								?>
							</select>
						</div>
					</div>
					<div class="parameter">
						<div class="name">
							Площадь участка (сот.)
						</div>
						<div class="val">
							<input id="square_min" class="square" placeholder="от <?= $block["filters"]["area_square"]["min"] ?>"/>
							<input id="square_max" class="square" placeholder="до <?= $block["filters"]["area_square"]["max"] ?>"/>
						</div>
					</div>
					<div class="parameter">
						<div class="name">
							Цена
						</div>
						<div class="val">
							<input id="price_min" class="price" placeholder="от <?= $block["filters"]["price"]["min"] ?>"/>
							<input id="price_max" class="price" placeholder="до <?= $block["filters"]["price"]["max"] ?>"/>
						</div>
					</div>
					<div class="buttons">
						<div class="button">
							Подобрать
						</div>
					</div>
				</div>
				<div class="map">
					<div class="button">
						На карте
					</div>
				</div>
			</div>
		</div>
		<?php endif; ?>

<?php
/// TEST DATA - размножаем проекты в тестовых целях
 
if ( ! empty( $block['items'] ) ) {
    $original_items = $block['items']; // Сохраняем исходный массив
    
    // Повторяем весь массив 8 раз (итого будет 8 копий)
    for ( $i = 1; $i < 5; $i++ ) {
        $block['items'] = array_merge( $block['items'], $original_items );
    }
}

?>


		<div class="content">
			<div class="map">
				<?php if ($block["map"]["type"] == "static"): ?>

						<img class="map-bg" src="<?= $block["map"]["static"]["img"] ?>" />
						<img class="map-animation" src="<?= $block["animation"] ?>" />
						<div class="poi">
							<?php 
								foreach ( $block["items"] as $key => $item ): 
									$poi_ico = ($item["spec"]["location"]["coords"]["ico"] <> "") ? $item["spec"]["location"]["coords"]["ico"] : $block["map"]["static"]["poi-ico"];
									$project_logo = $item["project"]["logo"];
									$poi_y = $item["spec"]["location"]["coords"]["lon"];
									$poi_x = $item["spec"]["location"]["coords"]["lat"];
									//$poi_title = ( $item["project"]["logo"] ) ? '<img class="logo" src="'.$item["project"]["logo"].'" alt="'.$item["project"]["title"].'">' : $item["project"]["title"];
									if ( $item["project"]["logo"] )
									{
										$poi_title = '<img class="logo" src="'.$item["project"]["logo"].'" alt="'.$item["project"]["title"].'">';
									}
									else {
										$poi_title = $item["project"]["title"];
									}
									
									
							?>
								<div class="item" project-status="<?= $item["project"]["status"] ?>" project-filterdata='<?= json_encode($item["filter"], JSON_UNESCAPED_UNICODE); ?>'>
									<img id="<?= $bUID ?>-img-<?= $key ?>" class="poi-ico" style="top:<?= $poi_y ?>%; left:<?= $poi_x ?>%;" src="<?= $poi_ico; ?>" />
									<span id="<?= $bUID ?>-text-<?= $key ?>" class="poi-name" style="top:<?= $poi_y+5 ?>%; left:<?= $poi_x-3 ?>%;"><?= $poi_title; ?></span>
								</div>
							<?php endforeach; ?>
						</div>


				<?php elseif($block["map"]["type"] == "service"): ?>
					<?= $block["map"]["service"]["code"] ?>
				<?php endif; ?>
			</div>
			<div class="actual">
				<?php foreach ( $block["items"] as $key => $item ): ?>
				<?php if ($item["project"]["status"] =="active"): ?>
				<div class="item" project-status="<?= $item["project"]["status"] ?>" project-filterdata='<?= json_encode($item["filter"], JSON_UNESCAPED_UNICODE); ?>'>
					<div class="desc">
						<div class="text">
							
							<?php if ($item["project"]["title"] <> ""): ?>
								<h3 class="project-title">
									<a class="link" href="<?= ($item["project"]["link"]["type"] == "page" ) ? $item["project"]["link"]["page"] : $item["link"]["custom"]; ?>">
										<?= $item["project"]["title"]; ?>
									</a>
								</h3>
							<?php endif; ?>
							<?php if ($item["project"]["description"] <> ""): ?>
								<div class="project-desc">
									<?= $item["project"]["description"]; ?>
								</div>
							<?php endif; ?>

							<?php if (count($item["goals"])): ?>
								<div class="goals">
									<?php foreach ( $item["goals"]["items"] as $goal_key => $goal_item ): ?>
										<div class="item">
											<div class="text">
												<?= $goal_item["name"]; ?>
												<?= $goal_item["text"]; ?>
											</div>
										</div>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
							<?php if (count($item["result"])): ?>
								<div class="result">
								<?php foreach ( $item["result"]["items"] as $result_key => $result_item ): ?>
									<div class="item">
										<img class="ico" src="<?= $result_item["ico"]; ?>" />
										<div class="text">
											<?= $result_item["name"]; ?>
											<?= $result_item["text"]; ?>
										</div>
									</div>
								<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
					<div class="gallery">
						<div class="<?= $bUID; ?>-area-carousel-class" id="carousel-<?= $bUID; ?>-area-<?= $key; ?>">
							<?php foreach ( $item["gallery"] as $keyGallery => $itemGallery ): ?>
								<?php if ($itemGallery["type"] == "img"): ?>
									<div class="f-carousel__slide area_gallery_item" data-fancybox="fancybox-carousel-<?= $bUID; ?>-area-<?= $key; ?>" data-src="<?= $itemGallery["img"]; ?>" data-thumb-src="<?= $itemGallery["img"]; ?>" style="background:url('<?= $itemGallery["img"]; ?>');">
										<div class="img_border w100h100p">
											<span class="img-label">
												<!--a href='${projectlink}' class="link"-->
													<!-- name -->
												<!--/a-->
											</span>
										</div>
									</div>
								<?php elseif ($itemGallery["type"] == "video"): ?>
									<div class="f-carousel__slide area_gallery_item" data-fancybox="fancybox-carousel-<?= $bUID; ?>-area-<?= $key; ?>">
										<?= $itemGallery["video"]; ?>
									</div>
								<?php endif; ?>

							<?php endforeach; ?>
						</div>
						<script>
						
						setTimeout(() => {
							projectsCarouselInit('carousel-<?= $bUID; ?>-area-<?= $key; ?>');
						}, 300);
						</script>

					</div>
				</div>
				<?php endif; ?>
				<?php endforeach ?>
			</div>
			<div class="done">
				<div class="row">
					<?php 
						$key = 0; 
						$prjoject_cnt = 1;
						$keylist = array();
					?>
					<?php //foreach ( $block["items"] as $key => $item ): ?>
					<?php 
						while (is_array($block["items"][$key]) and $prjoject_cnt <=3): 
							$item = $block["items"][$key]; 
							if ($item["project"]["status"] == "done"): 
							$keylist[] = $key;
					?>
						<div class="item" project-status="<?= $item["project"]["status"] ?>" project-filterdata='<?= json_encode($item["filter"], JSON_UNESCAPED_UNICODE); ?>' style="background:url('<?= $item["gallery"][0]["img"]; ?>');">
							<div class="desc">
								<div class="name">
									<?php if ($item["project"]["title"] <> ""): ?>
										<h3 class="project-title">
											<a class="link" href="<?= ($item["project"]["link"]["type"] == "page" ) ? $item["project"]["link"]["page"] : $item["link"]["custom"]; ?>">
												<?= $key; ?>-<?= $item["project"]["title"]; ?>
											</a>
										</h3>
									<?php endif; ?>
									<?php if ($item["spec"]["date"]["end"] <> ""): ?>
										<div class="date">
											<?php
												$dateString = $item["spec"]["date"]["end"];;

												$dt = new DateTime($dateString);

												$month   = (int)$dt->format('n');      // номер месяца от 1 до 12
												$quarter = (int)ceil($month / 3);      // 1-3 → 1, 4-6 → 2, 7-9 → 3, 10-12 → 4
												$year    = $dt->format('Y');

												$result = "$quarter кв $year";
											?>
											<div class="prefix">
												Сдан 
											</div>
											<div class="val">
												<?= $result; ?>
											</div>
										</div>
									<?php endif; ?>
								</div>
								<?php if ($item["project"]["description"] <> ""): ?>
									<div class="project-desc">
										<?= $item["project"]["description"]; ?>
									</div>
								<?php endif; ?>
								<?php if (count($item["goals"])): ?>
									<div class="goals">
										<?php foreach ( $item["goals"]["items"] as $goal_key => $goal_item ): ?>
											<div class="goals-item">
												<div class="text">
													<?= $goal_item["name"]; ?>
													<?= $goal_item["text"]; ?>
												</div>
											</div>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
								<?php if (count($item["result"])): ?>
									<div class="result">
									<?php foreach ( $item["result"]["items"] as $result_key => $result_item ): ?>
										<div class="result-item">
											<img class="ico" src="<?= $result_item["ico"]; ?>" />
											<div class="text">
												<?= $result_item["name"]; ?>
												<?= $result_item["text"]; ?>
											</div>
										</div>
									<?php endforeach; ?>
									</div>
								<?php endif; ?>

		
							</div>
						</div>
					<?php 
								$prjoject_cnt++;
							endif; 
							$key++; 
						endwhile; 
					?>
				</div>
				<div class="grid">
					<?php 
						//while (is_array($block["items"][$key])): 
						//	$item = $block["items"][$key]; 
						foreach ($block["items"] as $key => $item):
							if ($item["project"]["status"] == "done"): 
								$hide_item = (in_array($key,$keylist)) ? "hidden_item" : "";
					?>
						<div class="item <?= $hide_item ?>" project-status="<?= $item["project"]["status"] ?>" project-filterdata='<?= json_encode($item["filter"], JSON_UNESCAPED_UNICODE); ?>' style="background:url('<?= $item["gallery"][0]["img"]; ?>');">
							<div class="text">
								<?php if ($item["project"]["title"] <> ""): ?>
									<h3 class="project-title">
										<a class="link" href="<?= ($item["project"]["link"]["type"] == "page" ) ? $item["project"]["link"]["page"] : $item["link"]["custom"]; ?>">
											<?= $key; ?>-<?= $item["project"]["title"]; ?>
										</a>
									</h3>
								<?php endif; ?>
								<?php if ($item["project"]["description"] <> ""): ?>
									<div class="project-desc">
										<?= $item["project"]["description"]; ?>
									</div>
								<?php endif; ?>
								<?php if (count($item["result"])): ?>
									<div class="result">
									<?php foreach ( $item["result"]["items"] as $result_key => $result_item ): ?>
										<div class="result-item">
											<img class="ico" src="<?= $result_item["ico"]; ?>" />
											<div class="text">
												<?= $result_item["name"]; ?>
												<?= $result_item["text"]; ?>
											</div>
										</div>
									<?php endforeach; ?>
									</div>
								<?php endif; ?>
								<?php if ($item["spec"]["date"]["end"] <> ""): ?>
									<div class="date">
										<?php
											$dateString = $item["spec"]["date"]["end"];;
											$dt = new DateTime($dateString);
											$month   = (int)$dt->format('n');      // номер месяца от 1 до 12
											$quarter = (int)ceil($month / 3);      // 1-3 → 1, 4-6 → 2, 7-9 → 3, 10-12 → 4
											$year    = $dt->format('Y');

											echo $result = "Сдан $quarter кв $year";
										?>
									</div>
								<?php endif; ?>
							</div>
						</div>
					<?php 
							endif; 
							$key++; 
						endforeach;
						//endwhile; 
					?>
				</div>
			</div>
		</div>
	</div>
</div>

<script>

function projectsCarouselInit(id){
	Carousel(
		document.getElementById(id),
		{
			/*
			Autoscroll: {
				speed : 3,
				speedOnHover: 1
			},
			style: {
				//"--f-progressbar-color": "rgb(231,76,60)",
				//"--f-progressbar-height": "3px",
				//"--f-carousel-gap": "10px",
			},
			*/
		// Your custom options
		},
		{
			Lazyload,
			Arrows,
			//Dots,
			//Autoscroll,
			//Autoplay
		},
		//style: {
			//"--f-progressbar-color": "#111",
			//"--f-progressbar-height": "2px",
		//},
		).init();
}

</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('<?= $bUID; ?>');
    if (!container) return;

    // Элементы управления
    const statusActualBtn = container.querySelector('#actual');
    const statusDoneBtn = container.querySelector('#done');
    const contentActual = container.querySelector('.content .actual');
    const contentDone = container.querySelector('.content .done');
    const contentMap = container.querySelector('.content .map');
    const mapToggleBtn = container.querySelector('.map .button');
    const filterBtn = container.querySelector('.buttons .button');
    const districtInput = container.querySelector('#district');
    const squareMinInput = container.querySelector('#square_min');
    const squareMaxInput = container.querySelector('#square_max');
    const priceMinInput = container.querySelector('#price_min');
    const priceMaxInput = container.querySelector('#price_max');

    // 🔥 ГЛОБАЛЬНЫЙ СТАТУС — не зависит от классов в DOM
    let currentProjectStatus = 'active'; // по умолчанию "В продаже"

    // === Переключение вида: карта / список ===
	// === Переключение вида: карта / список ===
	let isMapView = false;

	mapToggleBtn?.addEventListener('click', function() {
		isMapView = !isMapView;
		
		if (isMapView) {
			// 🔹 Режим карты: показать карту, скрыть списки
			if (contentMap) contentMap.style.display = 'block';
			if (contentActual) contentActual.style.display = 'none';
			if (contentDone) contentDone.style.display = 'none';
			this.textContent = 'Списком';
			
			// 🔥 Применить фильтры к маркерам на карте
			setTimeout(filterMapMarkers, 200);
			
		} else {
			// 🔹 Режим списка: показать списки, скрыть карту
			if (contentMap) contentMap.style.display = 'none';
			
			// 1. Показать контейнер согласно текущему статусу
			if (contentActual) contentActual.style.display = (currentProjectStatus === 'active') ? 'flex' : 'none';
			if (contentDone) contentDone.style.display = (currentProjectStatus === 'done') ? 'flex' : 'none';
			
			// 🔥 2. Применить текущие фильтры к списку
			filterProjects();
			
			this.textContent = 'На карте';
		}
	});

	// === Переключение статуса ===
	function switchStatus(type) {
		// 🔥 Обновляем глобальный статус
		currentProjectStatus = (type === 'actual') ? 'active' : 'done';
		
		// Визуальное переключение кнопок
		if (type === 'actual') {
			statusActualBtn?.classList.add('active');
			statusDoneBtn?.classList.remove('active');
		} else {
			statusDoneBtn?.classList.add('active');
			statusActualBtn?.classList.remove('active');
		}
		
		// 🔥 FIX: Показ/скрытие списков ТОЛЬКО если НЕ в режиме карты
		if (!isMapView) {
			if (contentActual) contentActual.style.display = (type === 'actual') ? 'flex' : 'none';
			if (contentDone) contentDone.style.display = (type === 'done') ? 'flex' : 'none';
			
			// 🔥 Применить текущие фильтры к списку при переключении статуса
			filterProjects();
		}
		
		// Фильтрация маркеров на карте (работает всегда)
		filterMapMarkers();
	}

    // Инициализация
    switchStatus('actual');
    statusActualBtn?.addEventListener('click', () => switchStatus('actual'));
    statusDoneBtn?.addEventListener('click', () => switchStatus('done'));



	// === Фильтрация списков ===
	function filterProjects() {
		const visibleContainer = (currentProjectStatus === 'active') ? contentActual : contentDone;
		if (!visibleContainer || visibleContainer.style.display === 'none') return;

		// === 🔥 Читаем значения фильтров ===
		const districtRaw = districtInput?.value?.trim();
		const hasDistrictFilter = districtRaw && districtRaw !== 'any';
		const districtVal = hasDistrictFilter ? districtRaw.toLowerCase() : '';
		
		const squareMinRaw = squareMinInput?.value?.trim();
		const squareMaxRaw = squareMaxInput?.value?.trim();
		const priceMinRaw = priceMinInput?.value?.trim();
		const priceMaxRaw = priceMaxInput?.value?.trim();
		
		const hasFilters = hasDistrictFilter || 
						  squareMinRaw !== '' || squareMaxRaw !== '' || 
						  priceMinRaw !== '' || priceMaxRaw !== '';

		// === 🔥 Управляем видимостью .row в блоке "Завершенные" ===
		if (visibleContainer === contentDone) {
			const rowBlock = visibleContainer.querySelector('.row');
			if (rowBlock) {
				rowBlock.style.display = hasFilters ? 'none' : 'flex';
			}
		}

		// === Фильтрация элементов ===
		visibleContainer.querySelectorAll('.item[project-filterdata]').forEach(item => {
			try {
				// 🔥 Скрыть .hidden_item на десктопе, если нет фильтров
				const isHiddenItem = item.classList.contains('hidden_item');
				const isInDone = visibleContainer === contentDone;
				
				if (isInDone && isHiddenItem && !hasFilters) {
					item.style.display = 'none';
					return;
				}

				const filterDataRaw = item.getAttribute('project-filterdata');
				if (!filterDataRaw) return;
				
				const filterData = JSON.parse(filterDataRaw); // 🔥 Это МАССИВ [{key, value}, ...]
				let show = true;

				// 🔥 1. Фильтр по району (через .find, т.к. массив)
				if (hasDistrictFilter) {
					const districtFilter = filterData.find(f => f.key === 'district');
					const itemDistrict = districtFilter?.value?.val?.toLowerCase() || '';
					if (!itemDistrict.includes(districtVal)) show = false;
				}

				// 🔥 2. Фильтр по площади
				if (show && (squareMinRaw !== '' || squareMaxRaw !== '')) {
					const areaFilter = filterData.find(f => f.key === 'area_square');
					const itemSquare = parseFloat(areaFilter?.value?.min) || 0;
					if (squareMinRaw !== '' && itemSquare < parseFloat(squareMinRaw)) show = false;
					if (squareMaxRaw !== '' && itemSquare > parseFloat(squareMaxRaw)) show = false;
				}

				// 🔥 3. Фильтр по цене
				if (show && (priceMinRaw !== '' || priceMaxRaw !== '')) {
					const priceFilter = filterData.find(f => f.key === 'price');
					const itemPrice = parseFloat(priceFilter?.value?.min) || 0;
					if (priceMinRaw !== '' && itemPrice < parseFloat(priceMinRaw)) show = false;
					if (priceMaxRaw !== '' && itemPrice > parseFloat(priceMaxRaw)) show = false;
				}

				item.style.display = show ? 'flex' : 'none';
				
			} catch (e) {
				console.warn('❌ Фильтрация списка:', e, item);
			}
		});
		
		// 🔍 Лог для отладки
		console.log(`📋 Список: статус="${currentProjectStatus}", фильтры=${hasFilters ? 'есть' : 'нет'}`);
	}

	// 🔥 Пересчитывать фильтрацию при изменении размера окна
	let resizeTimeout;
	window.addEventListener('resize', () => {
		clearTimeout(resizeTimeout);
		resizeTimeout = setTimeout(() => {
			// Перезапускаем фильтрацию для актуального режима верстки
			filterProjects();
		}, 200);
	});	

    // === 🔥 Фильтрация маркеров на карте ===
	// === 🔥 Фильтрация маркеров на карте (ИСПРАВЛЕННАЯ) ===
	function filterMapMarkers() {
		const mapContainer = container?.querySelector('.content .map');
		if (!mapContainer || mapContainer.style.display === 'none') return;

		const currentStatus = currentProjectStatus;

		// === 🔥 Читаем значения фильтров ===
		let districtVal = (districtInput?.value || '').toLowerCase().trim();
		// 🔥 "any" = любой район = нет фильтра
		if (districtVal === 'any') districtVal = '';
		
		const squareMinRaw = squareMinInput?.value?.trim();
		const squareMaxRaw = squareMaxInput?.value?.trim();
		const priceMinRaw = priceMinInput?.value?.trim();
		const priceMaxRaw = priceMaxInput?.value?.trim();
		
		const squareMin = squareMinRaw !== '' ? parseFloat(squareMinRaw) || 0 : 0;
		const squareMax = squareMaxRaw !== '' ? parseFloat(squareMaxRaw) || Infinity : Infinity;
		const priceMin = priceMinRaw !== '' ? parseFloat(priceMinRaw) || 0 : 0;
		const priceMax = priceMaxRaw !== '' ? parseFloat(priceMaxRaw) || Infinity : Infinity;

		// === 🔥 Определяем, есть ли активные фильтры ===
		const hasFilters = districtVal || 
						  squareMinRaw !== '' || squareMaxRaw !== '' || 
						  priceMinRaw !== '' || priceMaxRaw !== '';

		const markers = mapContainer.querySelectorAll('.poi > .item[project-status]');
		
		markers.forEach(marker => {
			try {
				const status = marker.getAttribute('project-status');
				const filterDataRaw = marker.getAttribute('project-filterdata');
				if (!filterDataRaw) {
					marker.style.display = 'none';
					return;
				}

				const filterData = JSON.parse(filterDataRaw);
				let show = true;

				// 1. Статус — ВСЕГДА фильтруем
				if (status !== currentStatus) {
					show = false;
				}

				// 2-4. Остальные фильтры — только если заданы
				if (show && hasFilters) {
					// Район
					if (districtVal) {
						const df = filterData.find(f => f.key === 'district');
						const dVal = df?.value?.val?.toLowerCase() || '';
						if (!dVal.includes(districtVal)) show = false;
					}
					// Площадь
					if (show && (squareMinRaw !== '' || squareMaxRaw !== '')) {
						const af = filterData.find(f => f.key === 'area_square');
						const sq = parseFloat(af?.value?.min) || 0;
						if (squareMinRaw !== '' && sq < squareMin) show = false;
						if (squareMaxRaw !== '' && sq > squareMax) show = false;
					}
					// Цена
					if (show && (priceMinRaw !== '' || priceMaxRaw !== '')) {
						const pf = filterData.find(f => f.key === 'price');
						const pr = parseFloat(pf?.value?.min) || 0;
						if (priceMinRaw !== '' && pr < priceMin) show = false;
						if (priceMaxRaw !== '' && pr > priceMax) show = false;
					}
				}

				marker.style.display = show ? 'block' : 'none';
				
				if (show) {
					[' .poi-ico', '.poi-name'].forEach(sel => {
						const el = marker.querySelector(sel.trim());
						if (el && el.style.display === 'none') el.style.display = 'block';
					});
				}

			} catch (e) {
				console.warn('❌ Маркер:', e);
				marker.style.display = 'block';
			}
		});
		
		console.log(`✅ Карта: статус="${currentStatus}", маркеров=${markers.length}, фильтры=${hasFilters ? 'есть' : 'нет'}`);
	}

    // === Обработчики фильтров ===
	// === Debounce: задержка вызова функции ===
	function debounce(func, wait) {
		let timeout;
		return function executedFunction(...args) {
			const later = () => {
				clearTimeout(timeout);
				func(...args);
			};
			clearTimeout(timeout);
			timeout = setTimeout(later, wait);
		};
	}

	// === Обработчики с debounce (300 мс) ===
	const debouncedFilter = debounce(() => {
		filterProjects();
		filterMapMarkers();
	}, 300);

	filterBtn?.addEventListener('click', () => {
		// При клике — сразу, без задержки
		filterProjects();
		filterMapMarkers();
	});

	[districtInput, squareMinInput, squareMaxInput, priceMinInput, priceMaxInput].forEach(input => {
		if (!input) return;
		input.addEventListener('input', debouncedFilter);
		input.addEventListener('change', debouncedFilter);
		input.addEventListener('keypress', (e) => {
			if (e.key === 'Enter') {
				e.preventDefault();
				filterProjects();
				filterMapMarkers();
			}
		});
	});
    // === 🔥 ЕДИНАЯ инициализация ===
    setTimeout(() => {
        const mapContainer = container?.querySelector('.content .map');
        if (mapContainer && mapContainer.style.display !== 'none') {
            // Сначала сбрасываем стили
            mapContainer.querySelectorAll('.poi > .item[project-status]').forEach(m => {
                m.style.display = '';
                m.querySelectorAll('.poi-ico, .poi-name').forEach(el => {
                    if (el) el.style.display = '';
                });
            });
            // Затем применяем фильтрацию
            filterMapMarkers();
        }
    }, 500);

    // 🔍 Отладка (закомментировать в продакшене)
    setTimeout(() => {
        const mapContainer = container?.querySelector('.content .map');
        if (!mapContainer) return;
        
        const observer = new MutationObserver((mutations) => {
            mutations.forEach(m => {
                if (m.attributeName === 'style' && m.target.classList?.contains('item')) {
                    const display = m.target.style.display;
                    if (display === 'none') {
                        console.log('🕵️ Маркер скрыт:', m.target, 'caller:', new Error().stack);
                    }
                }
            });
        });
        
        mapContainer.querySelectorAll('.poi > .item').forEach(marker => {
            observer.observe(marker, { attributes: true, attributeFilter: ['style'] });
        });
        console.log('🔍 MutationObserver активен');
    }, 1000);	
});
</script>