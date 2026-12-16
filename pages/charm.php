<?php
  $chNotice = $_SESSION['charm_notice'] ?? ($_SESSION['flash_ok'] ?? null);
  $chErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['charm_notice'], $_SESSION['flash_ok'], $_SESSION['flash_err']);

  $safeCharmAva = static function ($petId): string {
    $pid = (int)$petId;
    $rel = '/view/image/avatar' . $pid . '.png';
    return is_file(DIR . $rel) ? $rel : '/view/image/avatar1.png';
  };
  $showCharmRules = ($state === 'lobby' && !empty($showHelp));

  $gamesDone = min(2, (int)$userCharm['games_today']);
  $questPct = (int)round(($gamesDone / 2) * 100);
  $claimed = (int)$userCharm['reward_claimed'] === 1;
  $fullGamesLeft = max(0, 10 - (int)$userCharm['games_today']);
  $playerShieldPreview = 500 + (int)round(($playerBeauty / 7) * 3);
  $playerDodgePreview = min(85, 60 + (int)($playerAgility['dodge_pct'] ?? 0));
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><?=$showCharmRules ? 'Правила игры в снежки' : 'Игра в снежки'?></div>
  </div>
</div>

<?php if (!empty($chErr)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14"><?=\core\Security::escape($chErr)?></div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($chNotice)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14 bold"><?=\core\Security::escape($chNotice)?></div></div></div>
  </div>
<?php endif; ?>

<?php if ($showCharmRules): ?>
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left p10 font_13">
      <div class="pvp_hero_banner">
        <img src="/view/image/snow_pvp.png?v=2" alt="Снежки">
      </div>
      <div class="pvp_tips_list mt7">
        <div class="pvp_tip_row">
          <img src="/view/image/event/snow.png" alt="">
          <span>В бою участвуют 5 питомцев. Игрок, потерявший всю защиту, выбывает. Побеждает последний оставшийся.</span>
        </div>
        <div class="pvp_tip_row">
          <img src="/view/image/icons/beauty.png" alt="">
          <span>Красота питомца усиливает защиту и бросок. Соперники подбираются по силе, чтобы бой был честным.</span>
        </div>
        <div class="pvp_tip_row">
          <img src="/view/image/icons/shield.png" alt="">
          <span><b>Уворот</b> (шанс от 60% + ловкость) отражает снежки, укрепляет защиту и отвечает контратакой. Не используйте больше 2 раз подряд.</span>
        </div>
        <div class="pvp_tip_row">
          <img src="/view/image/icons/best.png" alt="">
          <span>Фаворит боя (самый высокий рейтинг) получает бонус <b>x1.5</b> к награде сердечками за выбивание соперников.</span>
        </div>
        <div class="pvp_tip_row">
          <img src="/view/image/icons/collection.png" alt="">
          <span>За победу в первых 10 играх дня начисляется полная награда и есть шанс найти редкую деталь коллекции.</span>
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/charm" class="mb_ttl back"><span>Назад в снежки</span></a></div></div></div>
    </div></div></div></div></div>
  </div>

<?php elseif ($state === 'lobby'): ?>
  <!-- UNIFIED LOBBY -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p7 font_14">
      <div class="pvp_hero_banner">
        <img src="/view/image/snow_pvp.png?v=2" alt="Снежки">
      </div>

      <div class="stat_chips">
        <div class="stat_chip">
          <span class="stat_chip_lbl">Рейтинг</span>
          <span class="stat_chip_val"><img class="price_img" src="/view/image/event/snow.png" alt=""><?=(int)$userCharm['rating']?></span>
        </div>
        <div class="stat_chip">
          <span class="stat_chip_lbl">Защита</span>
          <span class="stat_chip_val"><img class="price_img" src="/view/image/icons/shield.png" alt=""><?=$playerShieldPreview?></span>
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
          <a href="/charm?in_queue=1&amp;r=<?=mt_rand(100, 999)?>" class="bbtn">
            <span class="br"><span class="bc">Встать в очередь</span></span>
          </a>
        </div>
        <div class="pvp_sub_note">
          5 участников, честный подбор соперников. Ваш шанс уворота: <b><?=$playerDodgePreview?>%</b>.
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <!-- UNIFIED DAILY QUEST -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p7">
      <div class="pvp_quest_head">
        <span class="pvp_quest_title"><img src="/view/image/icons/quest.png" alt="">Проведи 2 игры в снежки</span>
        <span class="pvp_quest_prog"><?=$gamesDone?> из 2</span>
      </div>
      <div class="prg pdark blue"><div class="end"><div class="rate" style="width:<?=$questPct?>%;"><div class="rr"><div class="rl"></div></div></div></div></div>
      <div class="pvp_quest_reward">
        <span>Награда:</span>
        <span class="pvp_reward_chip"><img src="/view/image/icons/coin.png" alt="">5</span>
        <span class="pvp_reward_chip"><img src="/view/image/icons/expirience.png" alt="">100</span>
      </div>
      <?php if ($gamesDone >= 2 && !$claimed): ?>
        <div class="pvp_cta_wrap">
          <a href="/charm_reward" class="bbtn"><span class="br"><span class="bc">Забрать награду</span></span></a>
        </div>
      <?php elseif ($claimed): ?>
        <div class="cntr c_green font_13 bold mt5"><img class="price_img" src="/view/image/icons/ok.png" alt="">Награда получена</div>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>

  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/best?charm=true" class="mb_ttl best"><span>Рейтинг лучших</span></a></div></div></div>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/charm?help=1" class="mb_ttl rules"><span>Правила игры в снежки</span></a></div></div></div>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/" class="mb_ttl back"><span>Назад</span></a></div></div></div>
    </div></div></div></div></div>
  </div>

<?php elseif ($state === 'starting'): ?>
  <!-- UNIFIED 5-SECOND PRE-GAME WAIT -->
  <?php
    $secLeft = max(0, (int)($battle['start_time'] ?? time()) - time());
    $btnRefreshLabel = $secLeft <= 0 ? 'В бой!' : 'Обновить';
  ?>
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p7 font_14">
      <div class="pvp_wait_head">
        <div class="pvp_wait_title">Снежный бой начинается!</div>
        <div class="pvp_countdown_row">
          <span class="pvp_pill<?=$secLeft <= 0 ? ' is_green' : ''?>">
            <img src="/view/image/icons/flag.png" alt="">
            <?=$secLeft > 0 ? 'До старта: ' . $secLeft . ' сек' : 'Можно начинать!'?>
          </span>
          <span class="pvp_pill is_green">
            <img src="/view/image/icons/online.png" alt="">
            Игроков: <?=count($battle['participants'])?> из 5
          </span>
        </div>
        <div class="pvp_wait_actions">
          <a href="/charm?r=<?=mt_rand(100, 999)?>" class="bbtn">
            <span class="br"><span class="bc"><img class="price_img" src="/view/image/icons/refresh.png" alt=""><?=$btnRefreshLabel?></span></span>
          </a>
          <a href="/charm?out_queue=1" class="bbtn_red">
            <span class="br"><span class="bc">Выйти</span></span>
          </a>
        </div>
      </div>

      <div class="hr3 mt10 mb7"></div>

      <div class="pvp_section_ttl">
        <span>Участники боя</span>
        <span class="c_gray font_12">Красота и рейтинг</span>
      </div>

      <div class="pvp_roster">
        <?php foreach ($battle['participants'] as $p):
          $isMe = !empty($p['is_player']);
          $avaSmall = \core\Charm::getSmallAvatar((int)($p['pet'] ?? 1));
        ?>
          <div class="pvp_roster_row<?=$isMe ? ' is_me' : ''?>">
            <div class="pvp_roster_left">
              <img class="pvp_roster_ava" src="<?=$avaSmall?>" alt="">
              <?php if (!empty($p['is_favorite'])): ?>
                <img class="price_img" src="/view/image/icons/best.png" alt="Фаворит" title="Фаворит боя">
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
              <span class="pvp_stat_item"><img src="/view/image/event/snow.png" alt=""><?=(int)$p['rating']?></span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div></div></div></div></div>
  </div>

  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p7">
      <div class="pvp_section_ttl"><span>Подсказки перед боем</span></div>
      <div class="pvp_tips_list">
        <div class="pvp_tip_row">
          <img src="/view/image/icons/target.png" alt="">
          <span>Выбирайте самого ослабленного соперника на панели целей, чтобы быстрее выбивать игроков и получать бонус.</span>
        </div>
        <div class="pvp_tip_row">
          <img src="/view/image/icons/shield.png" alt="">
          <span><b>Уворот</b> укрепляет защиту и отвечает снежком при успешном уклонении (не жмите 3 раза подряд).</span>
        </div>
        <div class="pvp_tip_row">
          <img src="/view/image/icons/best.png" alt="">
          <span>Фаворит со звёздочкой получает <b>x1.5</b> сердечек за выбивание соперников.</span>
        </div>
      </div>
    </div></div></div></div></div>
  </div>

<?php elseif ($state === 'battle'): ?>
  <!-- ACTIVE BATTLE HUD -->
  <?php
    $player = $battle['participants'][0];
    $targetIdx = (int)$battle['target_index'];
    $target = $battle['participants'][$targetIdx] ?? $battle['participants'][1];

    $targetShieldPct = max(0, min(100, (int)round(($target['shield'] / max(1, $target['max_shield'])) * 100)));
    $playerShieldPct = max(0, min(100, (int)round(($player['shield'] / max(1, $player['max_shield'])) * 100)));
    $dodgeChance = min(85, max(60, (int)($battle['dodge_chance'] ?? 60)));
    $consecDodges = (int)($battle['consec_dodges'] ?? 0);

    $aliveCount = 0;
    foreach ($battle['participants'] as $p) {
      if (!empty($p['alive'])) $aliveCount++;
    }
  ?>

  <!-- Live Match Status Chips -->
  <div class="stat_chips mt7">
    <div class="stat_chip">
      <span class="stat_chip_lbl">Раунд</span>
      <span class="stat_chip_val"><img class="price_img" src="/view/image/icons/flag.png" alt=""><?=(int)$battle['round']?></span>
    </div>
    <div class="stat_chip">
      <span class="stat_chip_lbl">В игре</span>
      <span class="stat_chip_val"><img class="price_img" src="/view/image/icons/online.png" alt=""><?=$aliveCount?> / 5</span>
    </div>
    <div class="stat_chip">
      <span class="stat_chip_lbl">Выбито</span>
      <span class="stat_chip_val"><img class="price_img" src="/view/image/event/snow.png" alt=""><?=(int)($player['kills'] ?? 0)?></span>
    </div>
  </div>

  <!-- Target Opponent Card -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p7 font_14">
      <div class="charm_battle_item">
        <div class="c_ava">
          <img src="<?=$safeCharmAva($target['pet'] ?? 1)?>" alt="">
        </div>
        <div class="c_content">
          <div>
            <?php if (!empty($target['is_favorite'])): ?>
              <img class="price_img" src="/view/image/icons/best.png" alt="Фаворит">
            <?php endif; ?>
            <?php if ((int)$target['id'] > 0): ?>
              <a class="td_no" href="/view_profile?pet_id=<?=(int)$target['id']?>"><span class="font_15 bold c_orange4"><?=\core\Security::escape($target['name'])?></span></a>
            <?php else: ?>
              <span class="font_15 bold c_orange4"><?=\core\Security::escape($target['name'])?></span>
            <?php endif; ?>
          </div>
          <div class="mt3 font_13">
            <img src="/view/image/icons/shield.png" class="price_img" alt="">
            <b><?=(int)$target['shield']?></b> <span class="c_gray font_12">из <?=(int)$target['max_shield']?></span>
            <?php if (!empty($target['last_damage'])): ?>
              <span class="fr c_orange4 bold">-<?=(int)$target['last_damage']?></span>
            <?php endif; ?>
          </div>

          <div class="mt3">
            <div class="prg pdark"><div class="end">
              <div class="rate charm fl" style="width:<?=$targetShieldPct?>%;"><div class="rr"><div class="rl"></div></div></div>
              <div class="rate charm_orange fl" style="width:<?=100 - $targetShieldPct?>%;"><div class="rr"><div class="rl"></div></div></div>
            </div></div>
          </div>

          <div class="mt7 omin_charm_btns">
            <div class="charm_btn_cont">
              <a href="/charm?change=1&amp;r=<?=mt_rand(100, 999)?>" class="bbtn_red"><span class="br"><span class="bc">Сменить</span></span></a>
            </div>
            <div class="charm_btn_cont">
              <a href="/charm?attack=1&amp;r=<?=mt_rand(100, 999)?>" class="bbtn"><span class="br"><span class="bc"><img class="price_img" src="/view/image/event/snow.png" alt="">Бросить</span></span></a>
            </div>
          </div>
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <!-- Compact 4-Opponent Quick Target Selector -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p7">
      <div class="pvp_section_ttl">
        <span>Соперники</span>
        <span class="c_gray font_12">Нажмите для выбора цели</span>
      </div>
      <div class="pvp_targets_grid">
        <?php for ($i = 1; $i <= 4; $i++):
          $opp = $battle['participants'][$i] ?? null;
          if (!$opp) continue;
          $oppAlive = !empty($opp['alive']);
          $oppPct = $oppAlive ? max(0, min(100, (int)round(($opp['shield'] / max(1, $opp['max_shield'])) * 100))) : 0;
          $isSel = ($i === $targetIdx && $oppAlive);
          $tileClass = 'pvp_target_tile' . ($isSel ? ' is_selected' : '') . (!$oppAlive ? ' is_ko' : '');
        ?>
          <?php if ($oppAlive): ?>
            <a href="/charm?target=<?=$i?>&amp;r=<?=mt_rand(100, 999)?>" class="<?=$tileClass?>">
          <?php else: ?>
            <div class="<?=$tileClass?>">
          <?php endif; ?>
            <img class="pvp_target_tile_ava" src="<?=\core\Charm::getSmallAvatar((int)($opp['pet'] ?? 1))?>" alt="">
            <div class="pvp_target_tile_body">
              <div class="pvp_target_tile_name"><?=\core\Security::escape($opp['name'])?></div>
              <div class="pvp_target_tile_hp">
                <?php if ($oppAlive): ?>
                  <img src="/view/image/icons/shield.png" alt="">
                  <span><?=(int)$opp['shield']?></span>
                <?php else: ?>
                  <span class="c_gray">Выбит</span>
                <?php endif; ?>
              </div>
              <div class="pvp_mini_bar"><div class="pvp_mini_bar_fill" style="width:<?=$oppPct?>%;"></div></div>
            </div>
          <?php if ($oppAlive): ?>
            </a>
          <?php else: ?>
            </div>
          <?php endif; ?>
        <?php endfor; ?>
      </div>
    </div></div></div></div></div>
  </div>

  <!-- Your Card -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p7 font_14">
      <div class="charm_battle_item">
        <div class="c_ava">
          <img src="<?=$safeCharmAva($player['pet'] ?? 1)?>" alt="">
        </div>
        <div class="c_content">
          <div>
            <span class="font_15 bold c_green"><?=\core\Security::escape($player['name'])?></span>
            <span class="pvp_me_tag">Вы</span>
          </div>
          <div class="mt3 font_13">
            <img src="/view/image/icons/shield.png" class="price_img" alt="">
            <b><?=(int)$player['shield']?></b> <span class="c_gray font_12">из <?=(int)$player['max_shield']?></span>
            <?php if (!empty($player['last_damage'])): ?>
              <span class="fr c_red bold">-<?=(int)$player['last_damage']?></span>
            <?php endif; ?>
          </div>

          <div class="mt3">
            <div class="prg pdark"><div class="end">
              <div class="rate charm fl" style="width:<?=$playerShieldPct?>%;"><div class="rr"><div class="rl"></div></div></div>
              <div class="rate charm_orange fl" style="width:<?=100 - $playerShieldPct?>%;"><div class="rr"><div class="rl"></div></div></div>
            </div></div>
          </div>

          <div class="mt7">
            <a href="/charm?dodge=1&amp;r=<?=mt_rand(100, 999)?>" class="bbtn" style="width: 100%;">
              <span class="br"><span class="bc"><img class="price_img" src="/view/image/icons/shield.png" alt=""><?=$consecDodges >= 2 ? 'Уворот (лучше бросить!)' : 'Уворот (' . $dodgeChance . '%)'?></span></span>
            </a>
          </div>
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <?php if (!empty($battle['log'])): ?>
    <div class="msg mrg_msg1 mt10 c_brown3">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p7 font_14">
        <div class="pvp_section_ttl"><span>Ход боя</span></div>
        <div class="charm_log">
          <?php foreach (array_reverse(array_slice($battle['log'], -6)) as $item): ?>
            <div class="log_item" style="color: <?=\core\Security::escape($item['color'] ?? '')?>"><?=$item['text']?></div>
          <?php endforeach; ?>
        </div>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

<?php elseif ($state === 'finished'): ?>
  <!-- UNIFIED BATTLE RESULTS -->
  <?php
    $res = $battle['results'] ?? [];
    $won = !empty($res['won']);
    $resList = $res['participants'] ?? [];
    usort($resList, static fn($a, $b) => ((int)!empty($b['alive']) <=> (int)!empty($a['alive'])) ?: ((int)($b['kills'] ?? 0) <=> (int)($a['kills'] ?? 0)) ?: ((int)($b['shield'] ?? 0) <=> (int)($a['shield'] ?? 0)));
  ?>

  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p7 font_14">
      <div class="cntr">
        <div class="pvp_result_banner<?=$won ? '' : ' is_loss'?>">
          <img src="<?=$won ? '/view/image/icons/award-1.png' : '/view/image/event/snow.png'?>" alt="">
          <span><?=$won ? 'Вы победили в бою!' : 'Бой окончен'?></span>
        </div>
      </div>

      <div class="pvp_roster mt5">
        <?php foreach ($resList as $pos => $p):
          $isMe = !empty($p['is_player']);
          $avaSmall = \core\Charm::getSmallAvatar((int)($p['pet'] ?? 1));
          $rDelta = (int)($p['rating_change'] ?? 0);
        ?>
          <div class="pvp_roster_row<?=$isMe ? ' is_me' : ''?>">
            <div class="pvp_roster_left">
              <?php if ($pos === 0 && !empty($p['alive'])): ?>
                <img class="price_img" src="/view/image/icons/award-1.png" alt="1">
              <?php endif; ?>
              <img class="pvp_roster_ava" src="<?=$avaSmall?>" alt="">
              <?php if (!empty($p['is_favorite'])): ?>
                <img class="price_img" src="/view/image/icons/best.png" alt="Фаворит">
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
              <?php if (!empty($p['kills'])): ?>
                <span class="pvp_stat_item" title="Выбито соперников"><img src="/view/image/event/snow.png" alt=""><?=(int)$p['kills']?></span>
              <?php endif; ?>
              <?php if ($isMe): ?>
                <span class="<?=$rDelta >= 0 ? 'c_green' : 'c_orange'?>"><?=$rDelta >= 0 ? '+' . $rDelta : $rDelta?></span>
              <?php endif; ?>
              <span class="c_gray">(<?=(int)$p['new_rating']?>)</span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <?php if (!empty($res['total_hearts']) || !empty($res['part_name'])): ?>
        <div class="hr3 mt7 mb7"></div>
        <div class="pvp_quest_reward">
          <span>Награда:</span>
          <?php if (!empty($res['win_hearts'])): ?>
            <span class="pvp_reward_chip"><img src="/view/image/icons/heart.png" alt=""><?=(int)$res['win_hearts']?></span>
          <?php endif; ?>
          <?php if (!empty($res['kills_bonus'])): ?>
            <span class="pvp_reward_chip"><img src="/view/image/icons/heart.png" alt="">+<?=(int)$res['kills_bonus']?> за выбивание</span>
          <?php endif; ?>
        </div>
        <?php if (!empty($res['part_name'])): ?>
          <div class="cntr mt5 font_13 c_green bold">
            <img class="price_img" src="/view/image/icons/collection.png" alt="">Находка: <?=\core\Security::escape($res['part_name'])?>
          </div>
        <?php endif; ?>
      <?php endif; ?>

      <div class="hr3 mt7 mb7"></div>

      <div class="cntr">
        <div class="font_14 bold c_orange4">Ваш рейтинг: <?=(int)$userCharm['rating']?></div>
        <div class="pvp_league_line">
          <img src="/view/image/icons/expirience.png" alt="">
          <span><?=\core\Security::escape($league)?></span>
        </div>
        <div class="pvp_cta_wrap">
          <a href="/charm?in_queue=1&amp;r=<?=mt_rand(100, 999)?>" class="bbtn">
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
        <span class="pvp_quest_title"><img src="/view/image/icons/quest.png" alt="">Проведи 2 игры в снежки</span>
        <span class="pvp_quest_prog"><?=$gamesDone?> из 2</span>
      </div>
      <div class="prg pdark blue"><div class="end"><div class="rate" style="width:<?=$questPct?>%;"><div class="rr"><div class="rl"></div></div></div></div></div>
      <div class="pvp_quest_reward">
        <span>Награда:</span>
        <span class="pvp_reward_chip"><img src="/view/image/icons/coin.png" alt="">5</span>
        <span class="pvp_reward_chip"><img src="/view/image/icons/expirience.png" alt="">100</span>
      </div>
      <?php if ($gamesDone >= 2 && !$claimed): ?>
        <div class="pvp_cta_wrap">
          <a href="/charm_reward" class="bbtn"><span class="br"><span class="bc">Забрать награду</span></span></a>
        </div>
      <?php elseif ($claimed): ?>
        <div class="cntr c_green font_13 bold mt5"><img class="price_img" src="/view/image/icons/ok.png" alt="">Награда получена</div>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>

  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/best?charm=true" class="mb_ttl best"><span>Рейтинг лучших</span></a></div></div></div>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/" class="mb_ttl back"><span>Назад</span></a></div></div></div>
    </div></div></div></div></div>
  </div>
<?php endif; ?>
