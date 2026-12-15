<?php if(isSet($error_sleep)): ?>
  <div class="msg mrg_msg1 mt10 c_brown">
    <div class="wr_bg">
      <div class="wr_c1">
        <div class="wr_c2">
          <div class="wr_c3">
            <div class="wr_c4">
              <span class="warning">Вам не хватает <img src="/view/image/icons/<?=$sleep[0] ?? 'coin'?>.png" class="price_img"><?=$error_sleep?></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

<div class="mt10">
  <?php if(isset($new_level)): ?>
    <div class="msg mrg_msg2 mt32">
		  <div class="wr_bg">
        <div class="wr_c3 m-3">
          <div class="wr_c4">
			      <div class="ttl mmt">
              <div class="tr">
                <div class="tc">Поздравляем!</div>
              </div>
            </div>
		  			<div class="pb5">
              <span class="text_log succes">
                <b>Вы достигли <?=$core->user['level']?> уровня!<br>Награда: <img class="price_img" src="/view/image/icons/coin.png"><?=$new_level[0]?> монет</b>
              </span>
            </div>
	  			</div>
        </div>
      </div>
	  </div>
    <div class="dbl mt7"></div>
  <?php endif; ?>

  <?php if($core->user['level'] >= 5 && $core->isTemporaryAccount()): ?>
    <div class="msg mrg_msg1 mt10 c_brown">
		  <div class="wr_bg">
        <div class="wr_c1">
          <div class="wr_c2">
            <div class="wr_c3">
              <div class="wr_c4" style="padding: 5px;">
			          <b class="c_green3 font_14">
                  <a href="/save" class="save_link font_14"><b>Сохрани питомца</b></a><span class=" font_14"> и получи <span><img class="price_img" src="/view/image/icons/coin.png">15</span></span>
                  <br>
                </b>
		          </div>
            </div>
          </div>
        </div>
      </div>
	  </div>
    <div class="dbl mt7"></div>
  <?php endif; ?>


  <?php if(isSet($act)): ?>
    <div class="lplate mt7">
      <div class="wr_c1">
        <div class="wr_c2">
          <div class="wr_c3 p4">
		        Сердечки <img class="price_img" src="/view/image/icons/heart.png">+<?=$act[0]?>,
            Опыт <img class="price_img" src="/view/image/icons/expirience.png">+<?=$act[1]?>
          </div>
        </div>
      </div>
    </div>
    <div class="dbl mt7"></div>
  <?php endif; ?>

	
  <?php if(isSet($sleep)){ ?>
  	<div class="pt10 ovh" style="margin-top: -5px;">
	  	<div class="tplate">
        <div class="wr_c1">
          <div class="wr_c2">
            <div class="wr_c3">
              <div class="wr_c4 sleep_box_flex">
                <div class="sleep_ava">
			            <div class="sleep"></div>
			            <img src="/view/image/avatars<?=$core->user['pet']?>.png" height="48" alt="">
                </div>
  			        <div class="sleep_info">
	  			        <b>Питомец устал и уснул</b><br>Проснется через: <b><?=$text_m?></b>
                </div>
		          </div>
            </div>
          </div>
        </div>
      </div>
	  </div>
  	<div class="cntr fs0 mt-11">
      <a href="/?wakeup" class="btn">
        <span class="br">
          <span class="bc plr5 tdn">Дать витаминку за <img class="price_img" src="/view/image/icons/<?=$sleep[0]?>.png"><?=$sleep[1]?></span>
        </span>
      </a>
    </div>
  <?php }else{
    $swapActs = !empty($core->getG($core->user, 'settings', 'swap_acts'));
    $firstAct = $swapActs ? 'play' : 'food';
    $secondAct = $swapActs ? 'food' : 'play';
    $actSlots = [
      'food' => ['data' => $food, 'pct' => $act_food_p ?? 0, 'item' => $my_food, 'href' => '/?food'],
      'play' => ['data' => $play, 'pct' => $act_play_p ?? 0, 'item' => $my_play, 'href' => '/?play'],
    ];
  ?>
    <div class="dbmenu">
      <div class="apanel">
        <table class="tbmenu">
          <tbody>
            <tr>
              <?php foreach ([$firstAct, $secondAct] as $slotKey):
                $s = $actSlots[$slotKey];
                $isDis = isset($s['data'][3][0]);
              ?>
                <td>
                  <span class="slot <?=$isDis ? 'dis' : ''?>">
                    <?php if ($s['pct'] > 0 && $s['pct'] < 100): ?>
                      <span class="aprg">
                        <span class="prg blue">
                          <span class="end">
                            <span class="rate" style="width:<?=$s['pct']?>%;">
                              <span class="rr"><span class="rl"></span></span>
                            </span>
                          </span>
                        </span>
                      </span>
                    <?php endif; ?>
                    <a href="<?=$isDis ? '/' : $s['href']?>" class="abtn">
                      <img src="/view/image/item/<?=$s['item']['name']?>.png" width="48" height="48" alt="">
                    </a>
                  </span>
                </td>
              <?php endforeach; ?>
                  
              <td>
                <!-- SHOW	-->
                <span class="slot <?=(isSet($cup[3][0]) ? 'dis' : '')?>">
                  <?php if($core->user['level'] >= 2){ ?>
  								  <a href="<?=(isSet($cup[3][0]) ? '/' : '/show')?>" class="abtn">
                      <img src="/view/image/item/<?=$new_cup['name']?>.png" width="48" height="48" alt="">
                    </a>
  								  <a href="<?=(isSet($cup[3][0]) ? '/' : '/show')?>">
                      <span class="alap">
                        <span class="step">
                          <?=$me_show['final']?>/3
                        </span>
                      </span>
                  </a>
                </span>
                <?php } else { ?>
                  <span class="abtn"></span>
                <?php } ?>
              </td>
            </tr>
            <tr>
              <?php foreach ([$firstAct, $secondAct] as $slotKey):
                $s = $actSlots[$slotKey];
              ?>
                <td class="center" style="vertical-align: top;">
                  <span class="act2"><?=isset($s['data'][3][0]) ? $s['data'][3][0] : $s['item']['ru']?></span>
                </td>
              <?php endforeach; ?>
              <?php if($core->user['level'] >= 2){ ?>
                <td style="vertical-align: top;">
                  <span class="act2"><?=(isSet($cup[3][0]) ? $cup[3][0] : 'На выставку')?></span>
                </td>
              <?php }else{ ?>
                <td style="vertical-align: top;">
                  <span class="act2">Свободно</span>
                </td>
              <?php } ?>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  <?php } ?>
</div>


<?php
  $plus = 0;
?>
<!-- CONTROLS 1-->
<div class="marea mt5">
	<div class="wr_bg">
    <div class="wr_c1">
      <div class="wr_c2">
        <div class="wr_c3">
          <div class="wr_c4">
           
            <?php if($core->user['level'] >= 2): ?>
              <div class="mbtn">
                <div class="mb_r">
                  <div class="mb_c">
                    <a href="/charm" class="mb_ttl no_icon">
					  					<img class="price_img" height="20" src="/view/image/item/access51.png" alt="">
                      <span>Снежки</span>
                      <span class="mbtn_meta <?=!empty($plusFlags['charm']) ? 'ready' : ''?>">
                        <?=htmlspecialchars($menuMeta['charm'] ?? '')?>
                        <?php if (!empty($plusFlags['charm'])): ?><img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"><?php endif; ?>
                      </span>
                    </a>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <?php if($core->user['level'] >= 7): ?>
              <div class="mbtn">
                <div class="mb_r">
                  <div class="mb_c">
                    <a href="/races" class="mb_ttl no_icon">
										  <img class="price_img" height="20" width="20" src="/view/image/icons/horse.png" alt="">
                      <span>Скачки</span>
                      <span class="mbtn_meta <?=!empty($plusFlags['races']) ? 'ready' : ''?>">
                        <?=htmlspecialchars($menuMeta['races'] ?? '')?>
                        <?php if (!empty($plusFlags['races'])): ?><img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"><?php endif; ?>
                      </span>
                    </a>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <?php if($core->user['level'] >= 5): ?>
              <div class="mbtn">
                <div class="mb_r">
                  <div class="mb_c">
                    <a href="/glade" class="mb_ttl glade">
								      <span>Поляна</span>
                      <span class="mbtn_meta <?=!empty($plusFlags['glade']) ? 'ready' : ''?>">
                        <?=htmlspecialchars($menuMeta['glade'] ?? '')?>
                        <?php if (!empty($plusFlags['glade'])): ?><img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"><?php endif; ?>
                      </span>
                    </a>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <?php if($core->user['level'] >= 4): ?>
  						<div class="mbtn">
                <div class="mb_r">
                  <div class="mb_c">
                    <a href="/travel" class="mb_ttl travel">
  								    <span>Прогулки</span>
                      <span class="mbtn_meta <?=!empty($plusFlags['travel']) ? 'ready' : ''?>">
                        <?=htmlspecialchars($menuMeta['travel'] ?? '')?>
                        <?php if (!empty($plusFlags['travel'])): ?><img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"><?php endif; ?>
                      </span>
                    </a>
                  </div>
                </div>
              </div>
            <?php endif; ?>

  					<div class="mbtn">
              <div class="mb_r">
                <div class="mb_c">
                  <a href="/train" class="mb_ttl train">
  								  <span>Тренировка</span>
                    <span class="mbtn_meta"><?=htmlspecialchars($menuMeta['train'] ?? '')?></span>
                  </a>
                </div>
              </div>
            </div>

            <?php if($core->user['level'] >= 8): ?>
						  <div class="mbtn">
                <div class="mb_r">
                  <div class="mb_c">
                    <a href="/assistants" class="mb_ttl assistants">
								      <span>Работники</span>
                      <span class="mbtn_meta"><?=htmlspecialchars($menuMeta['assi'] ?? '')?></span>
                    </a>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <?php if($core->user['level'] >= 5): ?>
  						<div class="mbtn">
                <div class="mb_r">
                  <div class="mb_c">
                    <a href="/jewels" class="mb_ttl jewels">
  								    <span>Драгоценности</span>
                      <span class="mbtn_meta <?=!empty($plusFlags['jewels']) ? 'ready' : ''?>">
                        <?=htmlspecialchars($menuMeta['jewels'] ?? '')?>
                        <?php if (!empty($plusFlags['jewels'])): ?><img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"><?php endif; ?>
                      </span>
                    </a>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <?php if($core->user['level'] >= 10): ?>
  						<div class="mbtn">
                <div class="mb_r">
                  <div class="mb_c">
                    <a href="/house" class="mb_ttl myhome">
  								    <span>Домик</span>
                      <span class="mbtn_meta"><?=htmlspecialchars($menuMeta['house'] ?? '')?></span>
                    </a>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <?php if($core->user['level'] >= 6): ?>
   						<div class="mbtn">
                <div class="mb_r">
                  <div class="mb_c">
                    <a href="/garden" class="mb_ttl garden">
  								    <span>Зимний сад</span>
                      <span class="mbtn_meta <?=!empty($plusFlags['garden']) ? 'ready' : ''?>">
                        <?=htmlspecialchars($menuMeta['garden'] ?? '')?>
                        <?php if (!empty($plusFlags['garden'])): ?><img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"><?php endif; ?>
                      </span>
                    </a>
                  </div>
                </div>
              </div>
            <?php endif; ?>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- !CONTROLS 1-->

<!-- CONTROLS 2-->
<div class="marea mt10">
	<div class="wr_bg">
    <div class="wr_c1">
      <div class="wr_c2">
        <div class="wr_c3">
          <div class="wr_c4">
					  <div class="mbtn orange">
              <div class="mb_r">
                <div class="mb_c">
                  <a href="/task" class="mb_ttl quest">
							      <span>Задания</span>
                    <span class="mbtn_meta">Медали и цели</span>
                  </a>
                </div>
              </div>
            </div>
            <div class="mbtn orange">
              <div class="mb_r">
                <div class="mb_c">
                  <a href="/categories" class="mb_ttl shop">
				            <span>Магазин</span>
                    <span class="mbtn_meta">Вещи и еда</span>
                  </a>
                </div>
              </div>
            </div>
            <div class="mbtn orange">
              <div class="mb_r">
                <div class="mb_c">
                  <a href="/best" class="mb_ttl best">
                    <span>Лучшие</span>
                    <span class="mbtn_meta">Рейтинги</span>
                  </a>
                </div>
              </div>
            </div>
            <?php if($core->user['level'] >= 5){ ?>
              <div class="mbtn orange">
                <div class="mb_r">
                  <div class="mb_c">
                    <a href="/paylist" class="mb_ttl coins">
                      <span>Монеты</span>
                      <span class="mbtn_meta">Обменник</span>
                    </a>
                  </div>
                </div>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>