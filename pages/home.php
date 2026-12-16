<?php
  $homeFlashOk = $_SESSION['flash_ok'] ?? null;
  unset($_SESSION['flash_ok']);
  $homeFlashErr = $_SESSION['flash_err'] ?? ($_SESSION['gate_err'] ?? null);
  unset($_SESSION['flash_err'], $_SESSION['gate_err']);

  $userLvl = (int)$core->user['level'];
  $gateShow       = \core\Core::getLevelGate('show');
  $gateCharm      = \core\Core::getLevelGate('charm');
  $gateHouse      = \core\Core::getLevelGate('house');
  $gateTravel     = \core\Core::getLevelGate('travel');
  $gateGlade      = \core\Core::getLevelGate('glade');
  $gateJewels     = \core\Core::getLevelGate('jewels');
  $gatePaylist    = \core\Core::getLevelGate('paylist');
  $gateGarden     = \core\Core::getLevelGate('garden');
  $gateAssistants = \core\Core::getLevelGate('assistants');

  if (!isset($claimableTasksCount)) {
    $claimableTasksCount = (new \core\TaskManager())->getClaimableCount((int)$core->user['id']);
  }
  $canAssembleCol = !empty($canAssembleCollections);
?>

<?php if (!empty($homeFlashErr)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($homeFlashErr)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($homeFlashOk)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($homeFlashOk)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (isset($error_sleep)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      Вам не хватает <img src="/view/image/icons/<?=$sleep[0] ?? 'coin'?>.png" class="price_img" alt=""><?=(int)$error_sleep?>
    </div></div></div>
  </div>
<?php endif; ?>

<div class="mt10">
  <?php if (isset($new_level)): ?>
    <?php
      $lvlCoins = (int)($new_level[0] ?? 0);
      $lvlHearts = (int)($new_level[1] ?? 0);
    ?>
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
              <span class="succes">
                <b>Вы достигли <?=$userLvl?> уровня!<br>Награда:
                  <img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$lvlCoins?> <?=\core\Core::numWord($lvlCoins, 'монета', 'монеты', 'монет')?><?php if ($lvlHearts > 0): ?>, <img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$lvlHearts?> <?=\core\Core::numWord($lvlHearts, 'сердечко', 'сердечка', 'сердечек')?><?php endif; ?></b>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="dbl mt7"></div>
  <?php endif; ?>

  <?php if ($userLvl >= 5 && $core->isTemporaryAccount()): ?>
    <div class="msg mrg_msg1 mt10 c_brown">
      <div class="wr_bg">
        <div class="wr_c1">
          <div class="wr_c2">
            <div class="wr_c3">
              <div class="wr_c4 p5">
                <b class="c_green3 font_14">
                  <a href="/save" class="save_link font_14"><b>Сохрани питомца</b></a><span class="font_14"> и получи <span><img class="price_img" src="/view/image/icons/coin.png" alt="">15</span></span>
                </b>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="dbl mt7"></div>
  <?php endif; ?>

  <?php if (isset($act)): ?>
    <div class="lplate mt7">
      <div class="wr_c1">
        <div class="wr_c2">
          <div class="wr_c3 p4">
            Сердечки <img class="price_img" src="/view/image/icons/heart.png" alt="">+<?=(int)$act[0]?>,
            Опыт <img class="price_img" src="/view/image/icons/expirience.png" alt="">+<?=(int)$act[1]?>
          </div>
        </div>
      </div>
    </div>
    <div class="dbl mt7"></div>
  <?php endif; ?>

  <?php if (isset($sleep)) { ?>
    <div class="pt10 ovh" style="margin-top: -5px;">
      <div class="tplate">
        <div class="wr_c1">
          <div class="wr_c2">
            <div class="wr_c3">
              <div class="wr_c4 sleep_box_flex">
                <div class="sleep_ava">
                  <div class="sleep"></div>
                  <img src="<?=\core\Core::getSleepAvatar((int)$core->user['pet'])?>" height="48" alt="">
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
          <span class="bc plr5 tdn">Дать витаминку за <img class="price_img" src="/view/image/icons/<?=$sleep[0]?>.png" alt=""><?=(int)$sleep[1]?></span>
        </span>
      </a>
    </div>
  <?php } else {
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
                            <span class="rate" style="width:<?=(int)$s['pct']?>%;">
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
                <!-- SHOW -->
                <span class="slot <?=(isset($cup[3][0]) ? 'dis' : '')?>">
                  <?php if ($userLvl >= $gateShow): ?>
                    <a href="<?=(isset($cup[3][0]) ? '/' : '/show')?>" class="abtn">
                      <img src="/view/image/item/<?=$new_cup['name']?>.png" width="48" height="48" alt="">
                    </a>
                    <a href="<?=(isset($cup[3][0]) ? '/' : '/show')?>">
                      <span class="alap">
                        <span class="step">
                          <?=(int)$me_show['final']?>/3
                        </span>
                      </span>
                    </a>
                  <?php else: ?>
                    <span class="abtn"></span>
                  <?php endif; ?>
                </span>
              </td>
            </tr>
            <tr>
              <?php foreach ([$firstAct, $secondAct] as $slotKey):
                $s = $actSlots[$slotKey];
              ?>
                <td class="center" style="vertical-align: top;">
                  <span class="act2"><?=isset($s['data'][3][0]) ? $s['data'][3][0] : \core\Security::escape($s['item']['ru'])?></span>
                </td>
              <?php endforeach; ?>
              <?php if ($userLvl >= $gateShow): ?>
                <td style="vertical-align: top;">
                  <span class="act2"><?=(isset($cup[3][0]) ? $cup[3][0] : 'На выставку')?></span>
                </td>
              <?php else: ?>
                <td style="vertical-align: top;">
                  <span class="act2">Выставка (<?=$gateShow?> ур.)</span>
                </td>
              <?php endif; ?>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  <?php } ?>
</div>

<!-- CONTROLS 1 -->
<div class="marea mt5">
  <div class="wr_bg">
    <div class="wr_c1">
      <div class="wr_c2">
        <div class="wr_c3">
          <div class="wr_c4">

            <?php if ($userLvl >= $gateCharm): ?>
              <div class="mbtn">
                <div class="mb_r">
                  <div class="mb_c">
                    <a href="/charm" class="mb_ttl no_icon">
                      <img class="price_img" height="20" src="/view/image/item/access51.png" alt="">
                      <span>Снежки</span>
                      <span class="mbtn_meta <?=!empty($plusFlags['charm']) ? 'ready' : ''?>">
                        <img class="price_img" src="/view/image/event/snow.png" width="14" height="14" alt=""><?=\core\Security::escape($menuMeta['charm'] ?? '')?>
                        <?php if (!empty($plusFlags['charm'])): ?><img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"><?php endif; ?>
                      </span>
                    </a>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <?php if ($userLvl >= 7): ?>
              <div class="mbtn">
                <div class="mb_r">
                  <div class="mb_c">
                    <a href="/races" class="mb_ttl no_icon">
                      <img class="price_img" height="20" width="20" src="/view/image/icons/horse.png" alt="">
                      <span>Скачки</span>
                      <span class="mbtn_meta <?=!empty($plusFlags['races']) ? 'ready' : ''?>">
                        <img class="price_img" src="/view/image/icons/horse.png" width="14" height="14" alt=""><?=\core\Security::escape($menuMeta['races'] ?? '')?>
                        <?php if (!empty($plusFlags['races'])): ?><img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"><?php endif; ?>
                      </span>
                    </a>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <?php if ($userLvl >= $gateGlade): ?>
              <div class="mbtn">
                <div class="mb_r">
                  <div class="mb_c">
                    <a href="/glade" class="mb_ttl glade">
                      <span>Поляна</span>
                      <span class="mbtn_meta <?=!empty($plusFlags['glade']) ? 'ready' : ''?>">
                        <?=\core\Security::escape($menuMeta['glade'] ?? '')?>
                        <?php if (!empty($plusFlags['glade'])): ?><img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"><?php endif; ?>
                      </span>
                    </a>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <?php if ($userLvl >= $gateTravel): ?>
              <div class="mbtn">
                <div class="mb_r">
                  <div class="mb_c">
                    <a href="/travel" class="mb_ttl travel">
                      <span>Прогулки</span>
                      <span class="mbtn_meta <?=!empty($plusFlags['travel']) ? 'ready' : ''?>">
                        <?=\core\Security::escape($menuMeta['travel'] ?? '')?>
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
                    <span class="mbtn_meta"><img class="price_img" src="/view/image/icons/glamour.png" alt=""><?=\core\Security::escape($menuMeta['train'] ?? '')?></span>
                  </a>
                </div>
              </div>
            </div>

            <?php if ($userLvl >= $gateAssistants): ?>
              <div class="mbtn">
                <div class="mb_r">
                  <div class="mb_c">
                    <a href="/assistants" class="mb_ttl assistants">
                      <span>Работники</span>
                      <span class="mbtn_meta"><?=\core\Security::escape($menuMeta['assi'] ?? '')?></span>
                    </a>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <?php if ($userLvl >= $gateJewels): ?>
              <div class="mbtn">
                <div class="mb_r">
                  <div class="mb_c">
                    <a href="/jewels" class="mb_ttl jewels">
                      <span>Драгоценности</span>
                      <span class="mbtn_meta <?=!empty($plusFlags['jewels']) ? 'ready' : ''?>">
                        <?=\core\Security::escape($menuMeta['jewels'] ?? '')?>
                        <?php if (!empty($plusFlags['jewels'])): ?><img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"><?php endif; ?>
                      </span>
                    </a>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <?php if ($userLvl >= $gateHouse): ?>
              <div class="mbtn">
                <div class="mb_r">
                  <div class="mb_c">
                    <a href="/house" class="mb_ttl myhome">
                      <span>Домик</span>
                      <span class="mbtn_meta"><img class="price_img" src="/view/image/icons/star2.png" alt=""><?=\core\Security::escape($menuMeta['house'] ?? '')?></span>
                    </a>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <?php if ($userLvl >= $gateGarden): ?>
              <div class="mbtn">
                <div class="mb_r">
                  <div class="mb_c">
                    <a href="/garden" class="mb_ttl garden">
                      <span>Зимний сад</span>
                      <span class="mbtn_meta <?=!empty($plusFlags['garden']) ? 'ready' : ''?>">
                        <?=\core\Security::escape($menuMeta['garden'] ?? '')?>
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
<!-- !CONTROLS 1 -->

<!-- CONTROLS 2 -->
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
                    <?php if ($claimableTasksCount > 0): ?>
                      <span class="mbtn_meta ready">Наград: <?=(int)$claimableTasksCount?> <img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"></span>
                    <?php else: ?>
                      <span class="mbtn_meta">Медали и цели</span>
                    <?php endif; ?>
                  </a>
                </div>
              </div>
            </div>
            <div class="mbtn orange">
              <div class="mb_r">
                <div class="mb_c">
                  <a href="/collections" class="mb_ttl collection">
                    <span>Коллекции</span>
                    <?php if ($canAssembleCol): ?>
                      <span class="mbtn_meta ready">Собрать! <img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"></span>
                    <?php else: ?>
                      <span class="mbtn_meta">Артефакты</span>
                    <?php endif; ?>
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
            <?php if ($userLvl >= $gatePaylist): ?>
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
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
