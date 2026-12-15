<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Игра в снежки</div>
  </div>
</div>

<?php if ($state === 'lobby'): ?>
  <!-- LOBBY -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
      <div class="cntr">
        <div class="mt7 mb5">
          <img src="/view/image/snow_pvp.png?v=2" alt="Snow PvP">
        </div>

        <div class="mt7 mb3 font_15 c_orange4">
          Ваш рейтинг: <?=$userCharm['rating']?>
        </div>
        <div class="mb7 c_green small mb2">
          <img src="/view/image/icons/expirience.png" width="16" class="price_img" alt=""> <?=htmlspecialchars($league)?>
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
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4" style="padding-left: 7px; padding-right: 7px;">
      Играйте в снежки, получайте призы!<br>В бою 5 игроков. Закидайте их всех ;)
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
      <div class="mt5 font_13" style="margin-bottom: 7px;">Проведи 2 игры в снежки</div>
      <div class="prg pdark blue m5"><div class="end"><div class="rate" style="width:<?=$questPct?>%;"><div class="rr"><div class="rl"></div></div></div></div></div>
      <div class="mb5">
        <div class="mt7 font_13" style="margin-top: -2px;">
          <div class="mb5">
            <span class="c_gray">Прогресс <?=$gamesDone?> из 2</span>
          </div>
          <span>
            Награда: <img class="price_img" src="/view/image/icons/coin.png" alt="">5, <img class="price_img" src="/view/image/icons/expirience.png" alt="">100
          </span>
        </div>
      </div>
      <?php if ($gamesDone >= 2 && !$claimed): ?>
        <div class="span3">
          <a href="/charm_reward" class="bbtn mt3 mb5 w160px"><span class="br"><span class="bc">Забрать награду</span></span></a>
        </div>
      <?php elseif ($claimed): ?>
        <div class="c_green small mt5">Награда получена!</div>
      <?php endif; ?>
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

        <div class="mt5 mb5 font_16 c_orange4">
          Участники
        </div>

        <div class="mt5 mb10 center">
          <table class="charm_list">
            <tbody>
              <?php foreach ($battle['participants'] as $p): ?>
                <tr>
                  <td class="left font_14">
                    <?php if ($p['is_favorite']): ?>
                      <img class="price_img" src="/view/image/icons/best.png" alt="Фаворит">
                    <?php endif; ?>
                    <?php if ($p['id'] > 0): ?>
                      <a href="/view_profile?pet_id=<?=$p['id']?>"><?=htmlspecialchars($p['name'])?></a>&nbsp;:
                    <?php else: ?>
                      <?=htmlspecialchars($p['name'])?>&nbsp;:
                    <?php endif; ?>
                  </td>
                  <td class="right font_14"><?=$p['rating']?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left" style="padding-top: 9px; padding-bottom: 9px;">
      <ul>
        <li>Каждые <img class="price_img" src="/view/image/icons/beauty.png" alt="">7 красоты дают <img class="price_img" src="/view/image/icons/shield.png" alt="">3 защиты и <img class="price_img" src="/view/image/event/snow.png" alt="">3 к броску</li>
        <li class="mb3">Игрок без защиты покидает бой</li>
        <li class="mb3">Выбивание игрока дает бонус к награде</li>
        <li>Выбивание <img class="price_img" src="/view/image/icons/best.png" alt="">фаворита дает особый бонус</li>
        <li class="mb3">Фаворит получает x2 награду за выбивание игроков</li>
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
      if ($p['alive']) $aliveCount++;
    }
  ?>

  <!-- Target Opponent Card -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
      <div class="charm_battle_item">
        <div class="c_ava">
          <img src="/view/image/avatar<?=$target['pet']?>.png" alt="">
        </div>
        <div class="c_content">
          <div class="mt5">
            <?php if ($target['id'] > 0): ?>
              <a class="td_no" href="/view_profile?pet_id=<?=$target['id']?>"><span class="font_15 c_orange4"><?=htmlspecialchars($target['name'])?></span></a>
            <?php else: ?>
              <span class="font_15 c_orange4"><?=htmlspecialchars($target['name'])?></span>
            <?php endif; ?>
          </div>
          <div class="mt3 font_13">
            <img src="/view/image/icons/shield.png" class="price_img" alt=""> <?=$target['shield']?>
            <?php if (!empty($target['last_damage'])): ?>
              <span class="fr pt2 c_orange4">-<?=$target['last_damage']?></span>
            <?php endif; ?>
          </div>

          <div>
            <div class="prg_cont">
              <div class="prg pdark"><div class="end">
                <div class="rate charm fl" style="width:<?=$targetShieldPct?>%;"><div class="rr"><div class="rl"></div></div></div>
                <div class="rate charm_orange fl" style="width:<?=100 - $targetShieldPct?>%;"><div class="rr"><div class="rl"></div></div></div>
              </div></div>
            </div>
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
          <img src="/view/image/avatar<?=$player['pet']?>.png" alt="">
        </div>
        <div class="c_content">
          <div class="mt5">
            <span class="font_15 c_orange4"><?=htmlspecialchars($player['name'])?></span>
          </div>
          <div class="mt3 font_13">
            <img src="/view/image/icons/shield.png" class="price_img" alt=""> <?=$player['shield']?>
            <?php if (!empty($player['last_damage'])): ?>
              <span class="fr pt2">-<?=$player['last_damage']?></span>
            <?php endif; ?>
          </div>

          <div class="mt2">
            <div class="prg_cont">
              <div class="prg pdark"><div class="end">
                <div class="rate charm fl" style="width:<?=$playerShieldPct?>%;"><div class="rr"><div class="rl"></div></div></div>
                <div class="rate charm_orange fl" style="width:<?=100 - $playerShieldPct?>%;"><div class="rr"><div class="rl"></div></div></div>
              </div></div>
            </div>
          </div>
        </div>
      </div>

      <div class="mt5">
        <a style="min-width: 90px; margin-top: -5px;" href="/charm?dodge=1&amp;r=<?=mt_rand(100, 999)?>" class="bbtn">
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
            <div class="log_item" style="color: <?=$item['color']?>"><?=$item['text']?></div>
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
      <div class="mt5 font_13" style="margin-bottom: 7px;">Проведи 2 игры в снежки</div>
      <div class="prg pdark blue m5"><div class="end"><div class="rate" style="width:<?=$questPct?>%;"><div class="rr"><div class="rl"></div></div></div></div></div>
      <div class="mb5">
        <div class="mt7 font_13" style="margin-top: -2px;">
          <div class="mb5">
            <span class="c_gray">Прогресс <?=$gamesDone?> из 2</span>
          </div>
          <span>
            Награда: <img class="price_img" src="/view/image/icons/coin.png" alt="">5, <img class="price_img" src="/view/image/icons/expirience.png" alt="">100
          </span>
        </div>
      </div>
      <?php if ($gamesDone >= 2 && !$claimed): ?>
        <div class="span3">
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

        <div class="mt5 mb5 c_green font_16">
          Результаты
        </div>

        <div class="mt5 mb10 center">
          <table class="charm_list">
            <tbody>
              <?php foreach ($res['participants'] as $p): ?>
                <tr>
                  <td class="left">
                    <?php if ($p['is_favorite']): ?>
                      <img class="price_img" src="/view/image/icons/best.png" alt="Фаворит">
                    <?php endif; ?>
                    <?php if ($p['id'] > 0): ?>
                      <a href="/view_profile?pet_id=<?=$p['id']?>"><?=htmlspecialchars($p['name'])?></a>&nbsp;:
                    <?php else: ?>
                      <?=htmlspecialchars($p['name'])?>&nbsp;:
                    <?php endif; ?>
                  </td>
                  <td class="right">
                    <?php if (!empty($p['is_player'])): ?>
                      <?php if ($p['rating_change'] >= 0): ?>
                        <span class="w40 c_green">+<?=$p['rating_change']?></span>
                      <?php else: ?>
                        <span class="w40 c_orange"><?=$p['rating_change']?></span>
                      <?php endif; ?>
                    <?php else: ?>
                      <span class="font_12 c_gray" title="За оффлайн-игрока играла система">0 (авто)</span>
                    <?php endif; ?>
                    <span class="c_gray">(<?=$p['new_rating']?>)</span>
                  </td>
                </tr>
              <?php endforeach; ?>

              <tr>
                <td colspan="2" class="cntr pt5 pb5 font_12 c_gray">
                  * За оффлайн-игроков играла система (их личный рейтинг не изменен).
                </td>
              </tr>

              <?php if (!empty($res['win_hearts'])): ?>
                <tr>
                  <td class="left c_green">
                    <div class="pt10">Награда:</div>
                  </td>
                  <td class="right c_green pt5">
                    <div class="pt10"><img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$res['win_hearts']?></div>
                  </td>
                </tr>
              <?php endif; ?>

              <?php if (!empty($res['kills_bonus'])): ?>
                <tr>
                  <td class="left c_green">Бонус за выбивание:</td>
                  <td class="right c_green"><img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$res['kills_bonus']?></td>
                </tr>
              <?php endif; ?>

              <?php if (!empty($res['part_name'])): ?>
                <tr>
                  <td class="left c_green">Находка:</td>
                  <td class="right c_green"><?=htmlspecialchars($res['part_name'])?></td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <div class="hr3 mt10 mb10"></div>

        <div class="mt7 mb3 font_15 c_orange4">
          Ваш рейтинг: <?=$userCharm['rating']?>
        </div>
        <div class="mb7 c_green small mb2">
          <img src="/view/image/icons/expirience.png" width="16" class="price_img" alt=""> <?=htmlspecialchars($league)?>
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
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4" style="padding-left: 7px; padding-right: 7px;">
      Играйте в снежки, получайте призы!<br>В бою 5 игроков. Закидайте их всех ;)
    </div></div></div></div></div>
  </div>
<?php endif; ?>
