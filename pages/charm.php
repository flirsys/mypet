<?php
  $chNotice = $_SESSION['charm_notice'] ?? ($_SESSION['flash_ok'] ?? null);
  $chErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['charm_notice'], $_SESSION['flash_ok'], $_SESSION['flash_err']);

  $safeCharmAva = static function ($petId): string {
    $pid = (int)$petId;
    $rel = '/view/image/avatar' . $pid . '.png';
    return is_file(DIR . $rel) ? $rel : '/view/image/avatar1.png';
  };
  $showCharmRules = ($state === 'lobby' && isset($_GET['help']));
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><?=$showCharmRules ? 'Правила игры в снежки' : 'Игра в снежки'?></div>
  </div>
</div>

<?php if (!empty($chErr)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4"><?=\core\Security::escape($chErr)?></div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($chNotice)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4"><?=\core\Security::escape($chNotice)?></div></div></div>
  </div>
<?php endif; ?>

<?php if ($showCharmRules): ?>
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left p10 font_13">
      <ul class="rules_list">
        <li>В бою участвуют 5 питомцев. Игрок, потерявший всю защиту, выбывает из боя.</li>
        <li>Защита и сила броска зависят от <img class="price_img" src="/view/image/icons/beauty.png" alt="">красоты питомца, а навык «Ловкость» повышает шанс уворота.</li>
        <li>Выбивание соперников приносит дополнительный бонус к награде сердечками.</li>
        <li><img class="price_img" src="/view/image/icons/best.png" alt="">Фаворит (участник с наивысшим рейтингом) получает бонус <b>&times;1.5</b> за выбивание игроков.</li>
        <li>За победу в бою можно найти редкую деталь коллекции и повысить рейтинг лиги.</li>
      </ul>
    </div></div></div></div></div>
  </div>
  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/charm" class="mb_ttl back"><span>Назад в снежки</span></a></div></div></div>
    </div></div></div></div></div>
  </div>

<?php elseif ($state === 'lobby'): ?>
  <!-- LOBBY -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
      <div class="cntr">
        <div class="mt7 mb5">
          <img src="/view/image/snow_pvp.png?v=2" alt="Снежки">
        </div>

        <div class="mt7 mb3 font_15 c_orange4">
          Ваш рейтинг: <?=(int)$userCharm['rating']?>
        </div>
        <div class="mb7 c_green small mb2">
          <img src="/view/image/icons/expirience.png" width="16" class="price_img" alt=""> <?=\core\Security::escape($league)?>
        </div>
        <div class="mt5 mb5">
          <a href="/charm?in_queue=1" class="bbtn" style="width: 160px;">
            <span class="br"><span class="bc">Встать в очередь</span></span>
          </a>
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 plr7">
      Играйте в снежки, получайте призы!<br>В бою 5 игроков. Закидайте их всех ;)
      <div class="mt3"><a href="/charm?help=1" class="c_green font_13">Правила игры в снежки</a></div>
    </div></div></div></div></div>
  </div>

  <!-- DAILY QUEST -->
  <?php
    $gamesDone = min(2, (int)$userCharm['games_today']);
    $questPct = (int)round(($gamesDone / 2) * 100);
    $claimed = (int)$userCharm['reward_claimed'] === 1;
  ?>
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mt5 font_13 mb7">Проведи 2 игры в снежки</div>
      <div class="prg pdark blue m5"><div class="end"><div class="rate" style="width:<?=$questPct?>%;"><div class="rr"><div class="rl"></div></div></div></div></div>
      <div class="mb5">
        <div class="mt5 font_13">
          <div class="mb5">
            <span class="c_gray">Прогресс <?=$gamesDone?> из 2</span>
          </div>
          <span>
            Награда: <img class="price_img" src="/view/image/icons/coin.png" alt="">5, <img class="price_img" src="/view/image/icons/expirience.png" alt="">100
          </span>
        </div>
      </div>
      <?php if ($gamesDone >= 2 && !$claimed): ?>
        <div>
          <a href="/charm_reward" class="bbtn mt3 mb5 w160px"><span class="br"><span class="bc">Забрать награду</span></span></a>
        </div>
      <?php elseif ($claimed): ?>
        <div class="c_green small mt5">Награда получена!</div>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>

  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/" class="mb_ttl back"><span>Назад</span></a></div></div></div>
    </div></div></div></div></div>
  </div>

<?php elseif ($state === 'starting'): ?>
  <!-- STARTING / COUNTDOWN -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
      <div class="cntr">
        <div class="mt5 mb10">
          <span class="c_green">
            Снежный бой начинается!<br>
            До начала: <?=max(1, (int)$battle['start_time'] - time())?> сек
          </span>
          <div class="mt10 mb5">
            <a href="/charm?r=<?=mt_rand(100, 999)?>" class="bbtn" style="width: 100px;">
              <span class="br"><span class="bc">Обновить</span></span>
            </a>
          </div>
        </div>

        <div class="hr3 mt10 mb10"></div>

        <div class="mt5 mb5 font_16 c_orange4">Участники</div>

        <div class="mt5 mb10 center">
          <table class="charm_list">
            <tbody>
              <?php foreach ($battle['participants'] as $p): ?>
                <tr>
                  <td class="left font_14">
                    <?php if (!empty($p['is_favorite'])): ?>
                      <img class="price_img" src="/view/image/icons/best.png" alt="Фаворит">
                    <?php endif; ?>
                    <?php if ((int)$p['id'] > 0): ?>
                      <a href="/view_profile?pet_id=<?=(int)$p['id']?>"><?=\core\Security::escape($p['name'])?></a>&nbsp;:
                    <?php else: ?>
                      <?=\core\Security::escape($p['name'])?>&nbsp;:
                    <?php endif; ?>
                  </td>
                  <td class="right font_14"><?=(int)$p['rating']?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left p10 font_13">
      <ul>
        <li><img class="price_img" src="/view/image/icons/beauty.png" alt="">Красота питомца усиливает защиту и силу броска</li>
        <li class="mb3">Игрок без защиты покидает бой</li>
        <li class="mb3">Выбивание игрока даёт бонус к награде сердечками</li>
        <li class="mb3"><img class="price_img" src="/view/image/icons/best.png" alt="">Фаворит получает <b>&times;1.5</b> награду за выбивание игроков</li>
      </ul>
    </div></div></div></div></div>
  </div>

<?php elseif ($state === 'battle'): ?>
  <!-- ACTIVE BATTLE ROUND -->
  <?php
    $player = $battle['participants'][0];
    $targetIdx = $battle['target_index'];
    $target = $battle['participants'][$targetIdx] ?? $battle['participants'][1];

    $targetShieldPct = max(0, min(100, (int)round(($target['shield'] / max(1, $target['max_shield'])) * 100)));
    $playerShieldPct = max(0, min(100, (int)round(($player['shield'] / max(1, $player['max_shield'])) * 100)));

    $aliveCount = 0;
    foreach ($battle['participants'] as $p) {
      if (!empty($p['alive'])) $aliveCount++;
    }
  ?>

  <!-- Target Opponent Card -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
      <div class="charm_battle_item">
        <div class="c_ava">
          <img src="<?=$safeCharmAva($target['pet'] ?? 1)?>" alt="">
        </div>
        <div class="c_content">
          <div class="mt5">
            <?php if ((int)$target['id'] > 0): ?>
              <a class="td_no" href="/view_profile?pet_id=<?=(int)$target['id']?>"><span class="font_15 c_orange4"><?=\core\Security::escape($target['name'])?></span></a>
            <?php else: ?>
              <span class="font_15 c_orange4"><?=\core\Security::escape($target['name'])?></span>
            <?php endif; ?>
          </div>
          <div class="mt3 font_13">
            <img src="/view/image/icons/shield.png" class="price_img" alt=""> <?=(int)$target['shield']?>
            <?php if (!empty($target['last_damage'])): ?>
              <span class="fr pt2 c_orange4">-<?=(int)$target['last_damage']?></span>
            <?php endif; ?>
          </div>

          <div class="mt2">
            <div class="prg pdark"><div class="end">
              <div class="rate charm fl" style="width:<?=$targetShieldPct?>%;"><div class="rr"><div class="rl"></div></div></div>
              <div class="rate charm_orange fl" style="width:<?=100 - $targetShieldPct?>%;"><div class="rr"><div class="rl"></div></div></div>
            </div></div>
          </div>

          <div class="mt10 omin_charm_btns">
            <div class="charm_btn_cont">
              <a href="/charm?change=1&amp;r=<?=mt_rand(100, 999)?>" class="bbtn_red"><span class="br"><span class="bc">Сменить</span></span></a>
            </div>
            <div class="charm_btn_cont">
              <a href="/charm?attack=1&amp;r=<?=mt_rand(100, 999)?>" class="bbtn"><span class="br"><span class="bc"><img class="price_img" src="/view/image/event/snow.png" alt=""> Бросить</span></span></a>
            </div>
          </div>
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <!-- Your Card -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
      <div class="charm_battle_item">
        <div class="c_ava">
          <img src="<?=$safeCharmAva($player['pet'] ?? 1)?>" alt="">
        </div>
        <div class="c_content">
          <div class="mt5">
            <span class="font_15 c_orange4"><?=\core\Security::escape($player['name'])?></span>
          </div>
          <div class="mt3 font_13">
            <img src="/view/image/icons/shield.png" class="price_img" alt=""> <?=(int)$player['shield']?>
            <?php if (!empty($player['last_damage'])): ?>
              <span class="fr pt2">-<?=(int)$player['last_damage']?></span>
            <?php endif; ?>
          </div>

          <div class="mt2">
            <div class="prg pdark"><div class="end">
              <div class="rate charm fl" style="width:<?=$playerShieldPct?>%;"><div class="rr"><div class="rl"></div></div></div>
              <div class="rate charm_orange fl" style="width:<?=100 - $playerShieldPct?>%;"><div class="rr"><div class="rl"></div></div></div>
            </div></div>
          </div>
        </div>
      </div>

      <div class="mt5">
        <a style="min-width: 90px;" href="/charm?dodge=1&amp;r=<?=mt_rand(100, 999)?>" class="bbtn">
          <span class="br"><span class="bc">Уворот</span></span>
        </a>
      </div>
    </div></div></div></div></div>
  </div>

  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
      Участников: <?=$aliveCount?>
    </div></div></div></div></div>
  </div>

  <?php if (!empty($battle['log'])): ?>
    <div class="msg mrg_msg1 mt10 c_brown3">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
        <div class="charm_log">
          <?php foreach (array_reverse(array_slice($battle['log'], -6)) as $item): ?>
            <div class="log_item" style="color: <?=\core\Security::escape($item['color'] ?? '')?>"><?=$item['text']?></div>
          <?php endforeach; ?>
        </div>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

<?php elseif ($state === 'finished'): ?>
  <!-- BATTLE RESULTS -->
  <?php
    $res = $battle['results'] ?? [];
    $won = !empty($res['won']);
    $gamesDone = min(2, (int)$userCharm['games_today']);
    $questPct = (int)round(($gamesDone / 2) * 100);
    $claimed = (int)$userCharm['reward_claimed'] === 1;
  ?>

  <!-- Daily Quest Progress -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mt5 font_13 mb7">Проведи 2 игры в снежки</div>
      <div class="prg pdark blue m5"><div class="end"><div class="rate" style="width:<?=$questPct?>%;"><div class="rr"><div class="rl"></div></div></div></div></div>
      <div class="mb5">
        <div class="mt5 font_13">
          <div class="mb5">
            <span class="c_gray">Прогресс <?=$gamesDone?> из 2</span>
          </div>
          <span>
            Награда: <img class="price_img" src="/view/image/icons/coin.png" alt="">5, <img class="price_img" src="/view/image/icons/expirience.png" alt="">100
          </span>
        </div>
      </div>
      <?php if ($gamesDone >= 2 && !$claimed): ?>
        <div>
          <a href="/charm_reward" class="bbtn mt3 mb5 w160px"><span class="br"><span class="bc">Забрать награду</span></span></a>
        </div>
      <?php elseif ($claimed): ?>
        <div class="c_green small mt5">Награда получена!</div>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>

  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
      <div class="cntr">
        <div class="mt5 mb7 cntr">
          <?php if ($won): ?>
            <span class="win">Вы победили!</span>
          <?php else: ?>
            <span class="c_orange font_16 bold">Бой окончен</span>
          <?php endif; ?>
        </div>

        <div class="hr3 mt5 mb10"></div>

        <div class="mt5 mb5 c_green font_16">Результаты</div>

        <div class="mt5 mb10 center">
          <table class="charm_list">
            <tbody>
              <?php foreach ($res['participants'] as $p): ?>
                <tr>
                  <td class="left">
                    <?php if (!empty($p['is_favorite'])): ?>
                      <img class="price_img" src="/view/image/icons/best.png" alt="Фаворит">
                    <?php endif; ?>
                    <?php if ((int)$p['id'] > 0): ?>
                      <a href="/view_profile?pet_id=<?=(int)$p['id']?>"><?=\core\Security::escape($p['name'])?></a>&nbsp;:
                    <?php else: ?>
                      <?=\core\Security::escape($p['name'])?>&nbsp;:
                    <?php endif; ?>
                  </td>
                  <td class="right">
                    <?php if (!empty($p['is_player'])): ?>
                      <?php if ((int)$p['rating_change'] >= 0): ?>
                        <span class="w40 c_green">+<?=(int)$p['rating_change']?></span>
                      <?php else: ?>
                        <span class="w40 c_orange"><?=(int)$p['rating_change']?></span>
                      <?php endif; ?>
                    <?php else: ?>
                      <span class="font_12 c_gray" title="За оффлайн-игрока играла система">0 (авто)</span>
                    <?php endif; ?>
                    <span class="c_gray">(<?=(int)$p['new_rating']?>)</span>
                  </td>
                </tr>
              <?php endforeach; ?>

              <tr>
                <td colspan="2" class="cntr pt5 pb5 font_12 c_gray">
                  * За оффлайн-игроков играла система (их личный рейтинг не изменён).
                </td>
              </tr>

              <?php if (!empty($res['win_hearts'])): ?>
                <tr>
                  <td class="left c_green"><div class="pt10">Награда:</div></td>
                  <td class="right c_green pt5"><div class="pt10"><img class="price_img" src="/view/image/icons/heart.png" alt=""><?=(int)$res['win_hearts']?></div></td>
                </tr>
              <?php endif; ?>

              <?php if (!empty($res['kills_bonus'])): ?>
                <tr>
                  <td class="left c_green">Бонус за выбивание:</td>
                  <td class="right c_green"><img class="price_img" src="/view/image/icons/heart.png" alt=""><?=(int)$res['kills_bonus']?></td>
                </tr>
              <?php endif; ?>

              <?php if (!empty($res['part_name'])): ?>
                <tr>
                  <td class="left c_green">Находка:</td>
                  <td class="right c_green"><?=\core\Security::escape($res['part_name'])?></td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <div class="hr3 mt10 mb10"></div>

        <div class="mt7 mb3 font_15 c_orange4">Ваш рейтинг: <?=(int)$userCharm['rating']?></div>
        <div class="mb7 c_green small mb2">
          <img src="/view/image/icons/expirience.png" width="16" class="price_img" alt=""> <?=\core\Security::escape($league)?>
        </div>
        <div class="mt5 mb5">
          <a href="/charm?in_queue=1" class="bbtn" style="width: 160px;">
            <span class="br"><span class="bc">Встать в очередь</span></span>
          </a>
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/" class="mb_ttl back"><span>Назад</span></a></div></div></div>
    </div></div></div></div></div>
  </div>
<?php endif; ?>
