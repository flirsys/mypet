<?php
  $winsDone = min(2, (int)$userRaces['wins_today']);
  $questPct = (int)round(($winsDone / 2) * 100);
  $claimed = (int)$userRaces['reward_claimed'] === 1;
  $fullGamesLeft = max(0, 10 - (int)$userRaces['games_today']);
  $showRaceRules = ($state === 'lobby' && !empty($showHelp));
  $agilityLvl = (int)($playerAgility['level'] ?? 0);
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><?=$showRaceRules ? 'Правила скачек' : 'Скачки'?></div>
  </div>
</div>

<?php if (!empty($raceNotice)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14 bold">
      <?=\core\Security::escape($raceNotice)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($raceError)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
      <?=\core\Security::escape($raceError)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if ($showRaceRules): ?>
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left p10 font_13">
      <div class="pvp_hero_banner">
        <img src="/view/image/races.png" alt="Скачки">
      </div>
      <div class="pvp_tips_list mt7">
        <div class="pvp_tip_row">
          <img src="/view/image/icons/horse.png" alt="">
          <span>В забеге участвуют 5 питомцев. Цель игры: прийти к финишу быстрее соперников и занять призовое место.</span>
        </div>
        <div class="pvp_tip_row">
          <img src="/view/image/icons/beauty.png" alt="">
          <span>Красота и навык «Ловкость» ускоряют лошадку и усиливают толчок. Соперники подбираются по силе.</span>
        </div>
        <div class="pvp_tip_row">
          <img src="/view/image/icons/boost.png" alt="">
          <span><b>Бежать</b> ускоряет лошадь и полностью заряжает толчок до 100%.</span>
        </div>
        <div class="pvp_tip_row">
          <img src="/view/image/icons/hand.png" alt="">
          <span><b>Толкнуть</b> отбрасывает выбранного соперника назад. Нажатие прямо на лошадь соперника сразу толкает её.</span>
        </div>
        <div class="pvp_tip_row">
          <img src="/view/image/icons/award-1.png" alt="">
          <span>Призовые 1, 2 и 3 места засчитываются в задание дня. За 1 место в первых 10 забегах дня можно найти деталь коллекции или самоцвет.</span>
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/races" class="mb_ttl back"><span>Назад в скачки</span></a></div></div></div>
  </div></div></div></div></div></div>

<?php elseif ($state === 'lobby'): ?>
  <!-- UNIFIED LOBBY -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p7 font_14">
      <div class="pvp_hero_banner">
        <img src="/view/image/races.png" alt="Скачки">
      </div>

      <div class="stat_chips">
        <div class="stat_chip">
          <span class="stat_chip_lbl">Рейтинг</span>
          <span class="stat_chip_val"><img class="price_img" src="/view/image/icons/horse.png" alt=""><?=(int)$userRaces['rating']?></span>
        </div>
        <div class="stat_chip">
          <span class="stat_chip_lbl">Ловкость</span>
          <span class="stat_chip_val"><img class="price_img" src="/view/image/icons/glade.png" alt=""><?=$agilityLvl?></span>
        </div>
        <div class="stat_chip">
          <span class="stat_chip_lbl">Полных игр</span>
          <span class="stat_chip_val"><img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$fullGamesLeft?> / 10</span>
        </div>
      </div>

      <div class="cntr mt5">
        <div class="pvp_league_line">
          <img src="/view/image/icons/expirience.png" alt="">
          <span><?=\core\Security::escape($league)?></span>
        </div>
        <div class="pvp_cta_wrap">
          <a href="/races?in_queue=1&amp;r=<?=mt_rand(100, 999)?>" class="bbtn">
            <span class="br"><span class="bc">Встать в очередь</span></span>
          </a>
        </div>
        <div class="pvp_sub_note">
          5 участников, честный подбор соперников. Толкайте лидера, когда толчок заряжен на 100%.
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <!-- UNIFIED DAILY QUEST -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p7">
      <div class="pvp_quest_head">
        <span class="pvp_quest_title"><img src="/view/image/icons/quest.png" alt="">Стань призёром скачек 2 раза</span>
        <span class="pvp_quest_prog"><?=$winsDone?> из 2</span>
      </div>
      <div class="prg pdark blue"><div class="end"><div class="rate" style="width:<?=$questPct?>%;"><div class="rr"><div class="rl"></div></div></div></div></div>
      <div class="pvp_quest_reward">
        <span>Награда:</span>
        <span class="pvp_reward_chip"><img src="/view/image/icons/coin.png" alt="">5</span>
        <span class="pvp_reward_chip"><img src="/view/image/icons/heart.png" alt="">300</span>
        <span class="pvp_reward_chip"><img src="/view/image/icons/expirience.png" alt="">300</span>
      </div>
      <?php if ($winsDone >= 2 && !$claimed): ?>
        <div class="pvp_cta_wrap">
          <a href="/races?claim_reward=1" class="bbtn"><span class="br"><span class="bc">Забрать награду</span></span></a>
        </div>
      <?php elseif ($claimed): ?>
        <div class="cntr c_green font_13 bold mt5"><img class="price_img" src="/view/image/icons/ok.png" alt="">Награда получена</div>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>

  <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/best?races=true" class="mb_ttl best"><span>Рейтинг лучших</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/races?help=1" class="mb_ttl rules"><span>Правила скачек</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/" class="mb_ttl back"><span>Назад</span></a></div></div></div>
  </div></div></div></div></div></div>

<?php elseif ($state === 'starting'): ?>
  <!-- UNIFIED 5-SECOND PRE-GAME WAIT -->
  <?php
    $secLeft = max(0, (int)($race['start_time'] ?? time()) - time());
    $btnRefreshLabel = $secLeft <= 0 ? 'На старт!' : 'Обновить';
  ?>
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p7 font_14">
      <div class="pvp_wait_head">
        <div class="pvp_wait_title">Забег начинается!</div>
        <div class="pvp_countdown_row">
          <span class="pvp_pill<?=$secLeft <= 0 ? ' is_green' : ''?>">
            <img src="/view/image/icons/flag.png" alt="">
            <?=$secLeft > 0 ? 'До старта: ' . $secLeft . ' сек' : 'Можно начинать!'?>
          </span>
          <span class="pvp_pill is_green">
            <img src="/view/image/icons/online.png" alt="">
            Игроков: <?=count($race['participants'])?> из 5
          </span>
        </div>
        <div class="pvp_wait_actions">
          <a href="/races?r=<?=mt_rand(100, 999)?>" class="bbtn">
            <span class="br"><span class="bc"><img class="price_img" src="/view/image/icons/refresh.png" alt=""><?=$btnRefreshLabel?></span></span>
          </a>
          <a href="/races?out_queue=1" class="bbtn_red">
            <span class="br"><span class="bc">Выйти</span></span>
          </a>
        </div>
      </div>

      <div class="hr3 mt10 mb7"></div>

      <div class="pvp_section_ttl">
        <span>Участники забега</span>
        <span class="c_gray font_12">Красота и рейтинг</span>
      </div>

      <div class="pvp_roster">
        <?php foreach ($race['participants'] as $p):
          $isMe = !empty($p['is_player']);
          $avaSmall = \core\Races::getSmallAvatar((int)($p['pet'] ?? 1));
        ?>
          <div class="pvp_roster_row<?=$isMe ? ' is_me' : ''?>">
            <div class="pvp_roster_left">
              <img class="pvp_roster_ava" src="<?=$avaSmall?>" alt="">
              <?php if (!empty($p['is_favorite'])): ?>
                <img class="price_img" src="/view/image/icons/best.png" alt="Фаворит" title="Фаворит забега">
              <?php endif; ?>
              <?php if ($isMe): ?>
                <span class="pvp_roster_name is_me"><?=\core\Security::escape($p['name'])?></span>
                <span class="pvp_me_tag">Вы</span>
              <?php elseif ((int)$p['id'] > 0): ?>
                <a class="pvp_roster_name" href="/view_profile?pet_id=<?=(int)$p['id']?>"><?=\core\Security::escape($p['name'])?></a>
              <?php else: ?>
                <span class="pvp_roster_name"><?=\core\Security::escape($p['name'])?></span>
              <?php endif; ?>
            </div>
            <div class="pvp_roster_stats">
              <span class="pvp_stat_item"><img src="/view/image/icons/beauty.png" alt=""><?=(int)$p['beauty']?></span>
              <span class="pvp_stat_item"><img src="/view/image/icons/horse.png" alt=""><?=(int)$p['rating']?></span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div></div></div></div></div>
  </div>

  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p7">
      <div class="pvp_section_ttl"><span>Подсказки перед стартом</span></div>
      <div class="pvp_tips_list">
        <div class="pvp_tip_row">
          <img src="/view/image/icons/boost.png" alt="">
          <span><b>Бежать</b> дает максимальный разгон и заряжает толчок обратно до 100%.</span>
        </div>
        <div class="pvp_tip_row">
          <img src="/view/image/icons/hand.png" alt="">
          <span>Нажимайте прямо на лошадку лидера, когда толчок на 100%, чтобы обойти его одним ходом.</span>
        </div>
        <div class="pvp_tip_row">
          <img src="/view/image/icons/award-1.png" alt="">
          <span>Попадание в тройку призёров повышает рейтинг и засчитывается в ежедневное задание.</span>
        </div>
      </div>
    </div></div></div></div></div>
  </div>

<?php elseif ($state === 'race'): ?>
  <!-- ACTIVE RACE TRACK & HUD -->
  <?php
    $pushCharge = (int)($race['push_charge'] ?? 100);
    $fillHeight = (int)round(73 * (max(0, min(100, $pushCharge)) / 100));
    $padTop = max(0, 73 - $fillHeight);

    $myDist = (int)($race['participants'][0]['distance'] ?? 20);
    $myPlace = 1;
    for ($k = 1; $k <= 4; $k++) {
      if ((int)($race['participants'][$k]['distance'] ?? 0) > $myDist) {
        $myPlace++;
      }
    }
    $targetIdx = (int)($race['target_index'] ?? 1);
    $targetName = (string)($race['participants'][$targetIdx]['name'] ?? 'Соперник');
  ?>

  <!-- Live Race Status Chips -->
  <div class="stat_chips mt7">
    <div class="stat_chip">
      <span class="stat_chip_lbl">Раунд</span>
      <span class="stat_chip_val"><img class="price_img" src="/view/image/icons/flag.png" alt=""><?=(int)$race['round']?></span>
    </div>
    <div class="stat_chip">
      <span class="stat_chip_lbl">Место</span>
      <span class="stat_chip_val"><img class="price_img" src="/view/image/icons/award-1.png" alt=""><?=$myPlace?> / 5</span>
    </div>
    <div class="stat_chip">
      <span class="stat_chip_lbl">Толчок</span>
      <span class="stat_chip_val"><img class="price_img" src="/view/image/icons/hand.png" alt=""><?=$pushCharge?>%</span>
    </div>
  </div>

  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p7 font_14">

      <div class="races_flag">
        <img src="/view/image/icons/flag.png" alt="">
      </div>

      <div style="margin-right: 10px;">
        <table class="traces" cellpadding="0" cellspacing="0">
          <?php foreach ($race['participants'] as $idx => $p):
            $pct = max(2, min(96, (int)round(($p['distance'] / \core\Races::TRACK_DISTANCE) * 100)));
            $isFinished = ($p['distance'] >= \core\Races::TRACK_DISTANCE);
            $isTarget = ($idx === $targetIdx);
            $avaSrc = \core\Races::getSmallAvatar((int)$p['pet']);
          ?>
            <?php if (!empty($p['is_player'])): ?>
              <tr>
                <td class="wi c_green bold">Я</td>
                <td class="wi">
                  <img class="price_img mt5" src="<?=$avaSrc?>" alt="">
                </td>
                <td>
                  <div class="hprg <?=$isFinished ? 'finish' : ''?>">
                    <div class="pback">
                      <div class="ppos" style="width: <?=$pct?>%"></div>
                      <img class="horse" style="left: <?=$pct?>%;" src="/view/image/icons/horse2.png" alt="">
                      <div class="small fr hprg_name c_green bold"><?=\core\Security::escape($p['name'])?></div>
                    </div>
                  </div>
                </td>
              </tr>
            <?php else: ?>
              <tr>
                <td class="wi c_orange4">
                  <?php if ($isTarget): ?>
                    <img src="/view/image/icons/target.png" alt="Цель">
                  <?php endif; ?>
                </td>
                <td class="wi">
                  <a href="/races?attack=<?=(int)$idx?>&amp;r=<?=mt_rand(10, 999)?>" title="Толкнуть <?=\core\Security::escape($p['name'])?>">
                    <img class="price_img mt5" src="<?=$avaSrc?>" alt="">
                  </a>
                </td>
                <td>
                  <div class="hprg <?=$isFinished ? 'finish' : ''?>">
                    <div class="pback">
                      <div class="ppos" style="width: <?=$pct?>%"></div>
                      <a href="/races?attack=<?=(int)$idx?>&amp;r=<?=mt_rand(10, 999)?>" title="Толкнуть <?=\core\Security::escape($p['name'])?>">
                        <img class="horse" style="left: <?=$pct?>%;" src="/view/image/icons/horse2.png" alt="">
                      </a>
                      <div class="small fr hprg_name"><?=\core\Security::escape($p['name'])?></div>
                    </div>
                  </div>
                </td>
              </tr>
            <?php endif; ?>
          <?php endforeach; ?>
        </table>

        <div class="cntr">
          <table class="taction" cellpadding="0" cellspacing="0">
            <tr>
              <td>
                <a class="abtn" href="/races?change=1&amp;r=<?=mt_rand(10, 999)?>">
                  <img src="/view/image/icons/target_48.png" width="48" height="48" alt="">
                </a>
                <div class="acaption">Сменить</div>
                <div class="font_11 c_gray"><?=\core\Security::escape($targetName)?></div>
              </td>
              <td>
                <a class="abtn" href="/races?attack=0&amp;r=<?=mt_rand(10, 999)?>">
                  <img src="/view/image/icons/hand.png" width="48" height="48" alt="">
                  <div style="overflow: hidden; width: 70px; max-height: 73px; border-radius: 14px; margin-top: -60px; margin-left: -11px; padding-top: <?=$padTop?>px;">
                    <div style="background-color: green; height: <?=$fillHeight?>px; width: 70px; opacity: 0.3;"></div>
                  </div>
                </a>
                <div class="acaption">Толкнуть</div>
                <div class="pvp_race_charge_badge<?=$pushCharge < 100 ? ' is_low' : ''?>"><?=$pushCharge >= 100 ? 'Заряд 100%' : 'Заряд ' . $pushCharge . '%'?></div>
              </td>
              <td>
                <a id="btn_go" class="abtn" href="/races?go=1&amp;r=<?=mt_rand(10, 999)?>">
                  <img src="/view/image/icons/boost.png" width="48" height="48" alt="">
                </a>
                <div id="abtn_caption" class="acaption">Бежать</div>
                <div class="font_11 c_green">+заряд 100%</div>
              </td>
            </tr>
          </table>
          <div class="pvp_sub_note">Нажмите на лошадку соперника, чтобы сразу толкнуть его.</div>
        </div>
      </div>

    </div></div></div></div></div>
  </div>

  <?php if (!empty($race['log'])): ?>
    <div class="msg mrg_msg1 mt10 c_brown3">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p7 font_14">
        <div class="pvp_section_ttl"><span>Ход забега</span></div>
        <div class="charm_log">
          <?php foreach (array_reverse($race['log']) as $item):
            $color = is_array($item) ? ($item['color'] ?? 'green') : 'green';
            $text  = is_array($item) ? ($item['text'] ?? '') : (string)$item;
          ?>
            <div class="log_item" style="color: <?=\core\Security::escape($color)?>"><?=\core\Security::escape($text)?></div>
          <?php endforeach; ?>
        </div>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

<?php elseif ($state === 'finished'): ?>
  <!-- UNIFIED RACE RESULTS -->
  <?php
    $res = $race['results'];
    $place = (int)($res['place'] ?? 5);
    $isPodium = ($place <= 3);
    $bannerIcon = $isPodium ? ('/view/image/icons/award-' . $place . '.png') : '/view/image/icons/horse.png';
    $bannerText = $place === 1 ? 'Победа! 1 место' : ($isPodium ? 'Призовое ' . $place . ' место!' : 'Финиш: ' . $place . ' место');
  ?>
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p7 font_14">
      <div class="cntr">
        <div class="pvp_result_banner<?=$isPodium ? '' : ' is_loss'?>">
          <img src="<?=$bannerIcon?>" alt="">
          <span><?=$bannerText?></span>
        </div>
      </div>

      <div class="pvp_roster mt5">
        <?php foreach ($res['standings'] as $pos => $st):
          $placeNum = $pos + 1;
          $isMe = !empty($st['is_player']);
          $avaSrc = \core\Races::getSmallAvatar((int)$st['pet']);
        ?>
          <div class="pvp_roster_row<?=$isMe ? ' is_me' : ''?>">
            <div class="pvp_roster_left">
              <?php if ($placeNum <= 3): ?>
                <img class="price_img" src="/view/image/icons/award-<?=$placeNum?>.png" alt="<?=$placeNum?>">
              <?php else: ?>
                <span class="c_gray font_12" style="width:16px;text-align:center;"><?=$placeNum?></span>
              <?php endif; ?>
              <img class="pvp_roster_ava" src="<?=$avaSrc?>" alt="">
              <?php if ($isMe): ?>
                <span class="pvp_roster_name is_me"><?=\core\Security::escape($st['name'])?></span>
                <span class="pvp_me_tag">Вы</span>
              <?php elseif ((int)$st['id'] > 0): ?>
                <a class="pvp_roster_name" href="/view_profile?pet_id=<?=(int)$st['id']?>"><?=\core\Security::escape($st['name'])?></a>
              <?php else: ?>
                <span class="pvp_roster_name"><?=\core\Security::escape($st['name'])?></span>
              <?php endif; ?>
            </div>
            <div class="pvp_roster_stats">
              <span class="c_green"><?=(int)$st['sec']?>с</span>
              <?php if ($isMe): ?>
                <span class="<?=(int)$res['rating_change'] >= 0 ? 'c_green' : 'c_orange'?>"><?=(int)$res['rating_change'] >= 0 ? '+' . (int)$res['rating_change'] : (int)$res['rating_change']?></span>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="hr3 mt7 mb7"></div>

      <div class="pvp_quest_reward">
        <span>Награда:</span>
        <span class="pvp_reward_chip"><img src="/view/image/icons/heart.png" alt=""><?=(int)$res['hearts']?></span>
        <?php if (!empty($res['exp'])): ?>
          <span class="pvp_reward_chip"><img src="/view/image/icons/expirience.png" alt=""><?=(int)$res['exp']?></span>
        <?php endif; ?>
      </div>
      <?php if (!empty($res['drop_text'])): ?>
        <div class="cntr mt5 font_13 c_green bold">
          <img class="price_img" src="/view/image/icons/collection.png" alt="">Бонус за 1 место: <?=\core\Security::escape($res['drop_text'])?>
        </div>
      <?php endif; ?>

      <div class="hr3 mt7 mb7"></div>

      <div class="cntr">
        <div class="font_14 bold c_orange4">
          Ваш рейтинг: <?=(int)$userRaces['rating']?>
          <?php if ((int)$res['rating_change'] >= 0): ?>
            <span class="c_green">(+<?=(int)$res['rating_change']?>)</span>
          <?php else: ?>
            <span class="c_orange">(<?=(int)$res['rating_change']?>)</span>
          <?php endif; ?>
        </div>
        <div class="pvp_league_line">
          <img src="/view/image/icons/expirience.png" alt="">
          <span><?=\core\Security::escape($league)?></span>
        </div>
        <div class="pvp_cta_wrap">
          <a href="/races?in_queue=1&amp;r=<?=mt_rand(100, 999)?>" class="bbtn">
            <span class="br"><span class="bc">Играть ещё</span></span>
          </a>
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <!-- UNIFIED DAILY QUEST -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p7">
      <div class="pvp_quest_head">
        <span class="pvp_quest_title"><img src="/view/image/icons/quest.png" alt="">Стань призёром скачек 2 раза</span>
        <span class="pvp_quest_prog"><?=$winsDone?> из 2</span>
      </div>
      <div class="prg pdark blue"><div class="end"><div class="rate" style="width:<?=$questPct?>%;"><div class="rr"><div class="rl"></div></div></div></div></div>
      <div class="pvp_quest_reward">
        <span>Награда:</span>
        <span class="pvp_reward_chip"><img src="/view/image/icons/coin.png" alt="">5</span>
        <span class="pvp_reward_chip"><img src="/view/image/icons/heart.png" alt="">300</span>
        <span class="pvp_reward_chip"><img src="/view/image/icons/expirience.png" alt="">300</span>
      </div>
      <?php if ($winsDone >= 2 && !$claimed): ?>
        <div class="pvp_cta_wrap">
          <a href="/races?claim_reward=1" class="bbtn"><span class="br"><span class="bc">Забрать награду</span></span></a>
        </div>
      <?php elseif ($claimed): ?>
        <div class="cntr c_green font_13 bold mt5"><img class="price_img" src="/view/image/icons/ok.png" alt="">Награда получена</div>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>

  <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/best?races=true" class="mb_ttl best"><span>Рейтинг лучших</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/" class="mb_ttl back"><span>Назад</span></a></div></div></div>
  </div></div></div></div></div></div>
<?php endif; ?>
