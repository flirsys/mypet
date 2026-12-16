<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Марафон</div></div></div>

<?php if ($message): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="succes"><?=htmlspecialchars($message)?></span>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if ($error): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="warning"><?=htmlspecialchars($error)?></span>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($canClaimPrev)): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_13">
      <div class="ui_row">
        <div class="ui_row_ico">
          <img src="/view/image/icons/award-1.png" width="32" height="32" alt="">
        </div>
        <div class="ui_row_body">
          <div class="ui_row_title c_green">Прошлый марафон завершён!</div>
          <div class="ui_row_sub">Вы участвовали и заслужили итоговую награду.</div>
        </div>
        <div class="ui_row_act">
          <form method="POST">
            <?=\core\Security::csrfField()?>
            <input type="hidden" name="claim_prev_rank" value="1">
            <button type="submit" class="bbtn_submit">
              <span class="bbtn"><span class="br"><span class="bc">Забрать приз</span></span></span>
            </button>
          </form>
        </div>
      </div>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- COMPACT MARATHON HEADER -->
<div class="msg mrg_msg1 mt10 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_13">
    <div class="orange_dark2 bold font_15 mb3"><?=htmlspecialchars($event['title'])?></div>
    <div class="c_brown4 mb5"><?=htmlspecialchars($event['description'])?></div>
    <div class="stat_chips">
      <div class="stat_chip">
        <span class="stat_chip_lbl">Осталось</span>
        <span class="stat_chip_val"><img class="price_img" src="/view/image/icons/calendar.png" alt=""><?=$timeFormatted?></span>
      </div>
      <div class="stat_chip">
        <span class="stat_chip_lbl">Ваши очки</span>
        <span class="stat_chip_val"><img class="price_img" src="/view/image/icons/star3.png" alt=""><?=$userScore?></span>
      </div>
      <div class="stat_chip">
        <span class="stat_chip_lbl">Место</span>
        <span class="stat_chip_val c_green">
          <?php if ($myRank > 0): ?>
            <img class="price_img" src="/view/image/icons/award-1.png" alt=""><?=(int)$myRank?>
          <?php else: ?>
            нет
          <?php endif; ?>
        </span>
      </div>
    </div>
  </div></div></div></div></div>
</div>

<!-- CLEAN NATIVE TABS (eliminates 3-ribbon sprawl) -->
<div class="msg mrg_msg1 mt10 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 tab_bar">
    <a class="<?=$tab === 'tiers' ? 'task_type1 bold' : 'task_type0'?>" href="/actions_list?tab=tiers">Награды за ступени</a>
    <img src="/view/img/ico16-separator.png" class="mlr5" width="16" height="16" alt="|">
    <a class="<?=$tab === 'top' ? 'task_type1 bold' : 'task_type0'?>" href="/actions_list?tab=top">Лидеры и призы</a>
  </div></div></div></div></div>
</div>

<?php if ($tab === 'tiers'): ?>
  <!-- PERSONAL MILESTONE TIERS -->
  <div class="msg mrg_msg1 mt5 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left p5">
      <?php
        $uLvlEv = max(1, (int)($core->user['level'] ?? 1));
        $tierIdx = 0;
        $tierCount = count(\core\Event::$tiers);
        foreach (\core\Event::$tiers as $tId => $tier):
          $tierIdx++;
          $isClaimed = in_array($tId, $claimedTiers);
          $canClaim = ($userScore >= $tier['target']) && !$isClaimed;
          $pct = min(100, (int)round(($userScore / $tier['target']) * 100));
          $tierHearts = (int)$tier['reward_heart'] + ($uLvlEv * $tId * 20);
      ?>
        <div class="tier_item">
          <div class="tier_head">
            <span class="bold <?=$isClaimed ? 'c_gray' : 'orange_dark2'?>"><?=htmlspecialchars($tier['title'])?></span>
            <?php if ($isClaimed): ?>
              <span class="c_green bold font_12"><img class="price_img" src="/view/image/icons/ok.png" alt=""> Получено</span>
            <?php else: ?>
              <span class="c_gray font_12"><b><?=min($userScore, $tier['target'])?></b> / <?=$tier['target']?></span>
            <?php endif; ?>
          </div>
          <div class="prg pdark blue mt3 mb3">
            <div class="end"><div class="rate" style="width:<?=$pct?>%;"><div class="rr"><div class="rl"></div></div></div></div>
          </div>
          <div class="tier_foot">
            <span class="c_brown4">
              <img class="price_img" src="/view/image/icons/coin.png" alt=""><b><?=(int)$tier['reward_coin']?></b>,
              <img class="price_img" src="/view/image/icons/heart.png" alt=""><b><?=$core->formatNumber($tierHearts)?></b>
              <?php if (!empty($tier['has_jewel'])): ?> <img class="price_img" src="/view/image/icons/jewels.png" alt="Самоцвет" title="Самоцвет"><?php endif; ?>
              <?php if (!empty($tier['has_part'])): ?> <img class="price_img" src="/view/image/icons/collection.png" alt="Деталь" title="Деталь коллекции"><?php endif; ?>
              <?php if (!empty($tier['has_chest'])): ?> <img class="price_img" src="/view/image/icons/chest.png" alt="Вещь" title="Случайная вещь"><?php endif; ?>
            </span>
            <?php if ($canClaim): ?>
              <form method="POST">
                <?=\core\Security::csrfField()?>
                <input type="hidden" name="claim_tier" value="<?=$tId?>">
                <button type="submit" class="bbtn_submit">
                  <span class="bbtn"><span class="br"><span class="bc">Забрать!</span></span></span>
                </button>
              </form>
            <?php endif; ?>
          </div>
        </div>
        <?php if ($tierIdx < $tierCount): ?><div class="hr4"></div><?php endif; ?>
      <?php endforeach; ?>
    </div></div></div></div></div>
  </div>

<?php else: ?>
  <!-- COMPACT PRIZES + LEADERBOARD -->
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p5">
      <div class="prize_grid">
        <div class="prize_card">
          <div><img class="price_img" src="/view/image/icons/award-1.png" alt="1"> <b>1 место</b></div>
          <div><img class="price_img" src="/view/image/icons/coin.png" alt="">1 500</div>
          <div><img class="price_img" src="/view/image/icons/heart.png" alt="">10к + деталь</div>
        </div>
        <div class="prize_card">
          <div><img class="price_img" src="/view/image/icons/award-2.png" alt="2"> <b>2 место</b></div>
          <div><img class="price_img" src="/view/image/icons/coin.png" alt="">1 000</div>
          <div><img class="price_img" src="/view/image/icons/heart.png" alt="">6к + деталь</div>
        </div>
        <div class="prize_card">
          <div><img class="price_img" src="/view/image/icons/award-3.png" alt="3"> <b>3 место</b></div>
          <div><img class="price_img" src="/view/image/icons/coin.png" alt="">600</div>
          <div><img class="price_img" src="/view/image/icons/heart.png" alt="">3.5к + 2 камня</div>
        </div>
      </div>
      <div class="cntr font_12 c_brown3 mb5">
        <div>4–10 места: <img class="price_img" src="/view/image/icons/coin.png" alt=""><b>250</b>, <img class="price_img" src="/view/image/icons/heart.png" alt=""><b>1.5к</b></div>
        <div>11+ места: <img class="price_img" src="/view/image/icons/coin.png" alt=""><b>100</b>, <img class="price_img" src="/view/image/icons/heart.png" alt=""><b>500</b></div>
      </div>
      <div class="hr4 mb5"></div>

      <?php if (!empty($leaderboard)): ?>
        <table class="players tlist font_14 td_un" style="width:100%;">
          <tbody>
            <tr class="c_black tlheader">
              <td style="width:48px;">Место</td>
              <td class="left">Питомец</td>
              <td style="width:65px;">Очки</td>
            </tr>
            <?php foreach ($leaderboard as $idx => $row):
              $isMe = ((int)$row['user_id'] === (int)$core->user['id']);
              $placeNum = $idx + 1;
            ?>
              <tr class="<?=$isMe ? 'me_row' : ''?>">
                <td class="cntr">
                  <?php if ($placeNum <= 3): ?>
                    <img class="price_img" src="/view/image/icons/award-<?=$placeNum?>.png" alt="<?=$placeNum?>">
                  <?php else: ?>
                    <?=$placeNum?>
                  <?php endif; ?>
                </td>
                <td class="left best_name">
                  <img src="<?=\core\Races::getSmallAvatar(isset($row['user_pet']) ? (int)$row['user_pet'] : 1)?>" class="price_img" alt="">
                  <a href="<?=$isMe ? '/profile' : ('/view_profile?pet_id=' . (int)$row['user_id'])?>" class="<?=$isMe ? 'c_green bold' : 'c_brown3 bold'?>"><?=\core\Security::escape($row['user_name'] ?? 'Игрок')?></a>
                </td>
                <td class="cntr"><b><?=(int)$row['score']?></b></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div class="cntr font_13 c_gray p5">Пока нет участников, наберите первые очки!</div>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/" class="mb_ttl back">Назад</a></div></div></div>
</div></div></div></div></div></div>
