<?php
$dailyIcons = [
  1 => '/view/image/icons/food_play.png',
  2 => '/view/image/event/snow.png',
  3 => '/view/image/icons/show.png',
];
$formAction = ($type === 'all') ? '/task' : ('/task?type=' . htmlspecialchars($type));
?>

<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><span class="orange_dark">Задания</span></div>
  </div>
</div>

<?php if (!empty($success)): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="succes"><?=htmlspecialchars($success)?></span>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="warning"><?=htmlspecialchars($error)?></span>
    </div></div></div>
  </div>
<?php endif; ?>

<!-- TASK TYPE FILTERS (1-to-1 mpets.mobi) -->
<div class="msg mrg_msg1 mt10 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 tab_bar">
    <a class="<?=$type === 'all' ? 'task_type1 bold' : 'task_type0'?>" href="/task?type=all">Все</a>
    <img src="/view/img/ico16-separator.png" class="mlr5" width="16" height="16" alt="|">
    <a class="<?=$type === 'daily' ? 'task_type1 bold' : 'task_type0'?>" href="/task?type=daily">Ежедневные</a>
    <img src="/view/img/ico16-separator.png" class="mlr5" width="16" height="16" alt="|">
    <a class="<?=$type === 'single' ? 'task_type1 bold' : 'task_type0'?>" href="/task?type=single">Разовые</a>
  </div></div></div></div></div>
</div>

<!-- TASKS LIST -->
<?php if (empty($tasksWithProgress)): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr p10 font_14 c_gray">
      В этой категории пока нет активных заданий.
    </div></div></div></div></div>
  </div>
<?php else: ?>
  <?php foreach ($tasksWithProgress as $item):
    $t = $item['task'];
    $p = $item['progress'];
    $claimed = $item['claimed'];
    $isMedal = $item['is_medal'];
    $tid = (int)$t['id'];
  ?>

    <?php if ($isMedal):
      $medalPct = $p['total'] > 0 ? min(100, (int)round(($p['completed'] / $p['total']) * 100)) : 0;
    ?>
      <!-- COMPACT FULL-WIDTH 3-ZONE MEDAL CARD (0% side void) -->
      <div class="msg mrg_msg2 mt10">
        <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 c_brown4">
          <div class="ui_row">
            <?php $medalIco = is_file(DIR . '/view/image/item/' . $t['icon'] . '.png') ? $t['icon'] : 'medal1'; ?>
            <a class="ui_row_ico" href="/task_detail?id=<?=$tid?>">
              <img class="task_img" src="/view/image/item/<?=htmlspecialchars($medalIco)?>.png" alt="">
            </a>
            <div class="ui_row_body">
              <div class="ui_row_title">
                <a href="/task_detail?id=<?=$tid?>"><?=htmlspecialchars($t['title'])?></a>
                <?php if (!empty($t['bonus_text'])): ?>
                  <span class="succes font_12"> &middot; <?=htmlspecialchars($t['bonus_text'])?></span>
                <?php endif; ?>
              </div>
              <?php if (!$claimed): ?>
                <div class="prg pdark blue mt2 mb2">
                  <div class="end"><div class="rate" style="width:<?=$medalPct?>%;"><div class="rr"><div class="rl"></div></div></div></div>
                </div>
                <div class="ui_row_sub">Прогресс: <b><?=$p['completed']?> из <?=$p['total']?></b></div>
              <?php else: ?>
                <div class="ui_row_sub succes bold"><img class="price_img" src="/view/image/icons/ok.png" alt=""> Медаль получена</div>
              <?php endif; ?>
            </div>
            <div class="ui_row_act">
              <?php if ($p['is_all_done'] && !$claimed): ?>
                <form action="<?=$formAction?>" method="POST">
                  <?=\core\Security::csrfField()?>
                  <input type="hidden" name="claim_task_id" value="<?=$tid?>">
                  <button type="submit" class="bbtn_submit">
                    <span class="bbtn"><span class="br"><span class="bc">Забрать!</span></span></span>
                  </button>
                </form>
              <?php else: ?>
                <a class="bbtn" href="/task_detail?id=<?=$tid?>"><span class="br"><span class="bc">Подробнее</span></span></a>
              <?php endif; ?>
              <?php if ($type === 'all' && $allMedalsCount > 1): ?>
                <a class="ui_row_link" href="/task?type=single">Все медали (<?=$claimedMedalsCount?>/<?=$allMedalsCount?>)</a>
              <?php endif; ?>
            </div>
          </div>
        </div></div></div></div></div>
      </div>

    <?php else: ?>
      <!-- REGULAR / DAILY QUEST CARD WITH YELLOW RIBBON (1-to-1 mpets.mobi) -->
      <?php
        $sumCurrent = 0;
        $sumTarget = 0;
        foreach ($p['requirements'] as $req) {
          $sumCurrent += (int)$req['current'];
          $sumTarget += max(1, (int)$req['target']);
        }
        $pct = $sumTarget > 0 ? min(100, (int)round(($sumCurrent / $sumTarget) * 100)) : 0;
        $ribbonIcon = $dailyIcons[$tid] ?? '/view/image/icons/quest.png';

        $rewardParts = [];
        if (!empty($t['reward_coin']))  $rewardParts[] = '<img class="price_img" src="/view/image/icons/coin.png" alt="">' . (int)$t['reward_coin'];
        if (!empty($t['reward_heart'])) $rewardParts[] = '<img class="price_img" src="/view/image/icons/heart.png" alt="">' . $core->formatNumber((int)$t['reward_heart']);
        if (!empty($t['reward_exp']))   $rewardParts[] = '<img class="price_img" src="/view/image/icons/expirience.png" alt="">' . (int)$t['reward_exp'];
      ?>
      <div class="msg mrg_msg2 mt32">
        <div class="wr_bg">
          <div class="wr_c3 m-3"><div class="wr_c4 c_brown4">
            <div class="ttl lyell mmt">
              <div class="tr">
                <div class="tc">
                  <img src="<?=$ribbonIcon?>" width="16" height="16" alt="">
                  <span><?=htmlspecialchars($t['title'])?></span>
                </div>
              </div>
            </div>

            <div class="mt5 mb3 font_13">
              <?=htmlspecialchars($t['description'] ?: $t['title'])?>
            </div>

            <?php if (count($p['requirements']) > 1 && !$claimed): ?>
              <div class="task_sub_reqs">
                <?php foreach ($p['requirements'] as $req): ?>
                  <span class="<?=!empty($req['is_done']) ? 'succes' : 'c_brown3'?>">
                    <?php if (!empty($req['is_done'])): ?><img class="price_img" src="/view/image/icons/ok.png" alt=""><?php endif; ?>
                    <?=htmlspecialchars($req['title'])?>: <b><?=(int)$req['current']?>/<?=(int)$req['target']?></b>
                  </span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <?php if (!$claimed): ?>
              <div class="prg pdark blue m5">
                <div class="end">
                  <div class="rate" style="width:<?=$pct?>%;">
                    <div class="rr"><div class="rl"></div></div>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <div class="ui_row_meta_line mt3 mb3 plr5">
              <span>
                <?php if ($claimed): ?>
                  <span class="succes bold"><img class="price_img" src="/view/image/icons/ok.png" alt=""> Выполнено</span>
                  <?php if (($t['type'] ?? '') === 'daily'): ?>
                    <span class="c_gray font_12">(завтра снова)</span>
                  <?php endif; ?>
                <?php else: ?>
                  <span class="c_gray">Прогресс: <b><?=$sumCurrent?> из <?=$sumTarget?></b></span>
                <?php endif; ?>
              </span>
              <?php if (!empty($rewardParts)): ?>
                <span class="c_brown3">Награда: <?=implode(', ', $rewardParts)?></span>
              <?php endif; ?>
            </div>

            <?php if ($p['is_all_done'] && !$claimed): ?>
              <div class="cntr mt5 mb3">
                <form action="<?=$formAction?>" method="POST">
                  <?=\core\Security::csrfField()?>
                  <input type="hidden" name="claim_task_id" value="<?=$tid?>">
                  <button type="submit" class="bbtn_submit">
                    <span class="bbtn"><span class="br"><span class="bc">Забрать награду!</span></span></span>
                  </button>
                </form>
              </div>
            <?php endif; ?>
          </div></div>
        </div>
      </div>
    <?php endif; ?>

  <?php endforeach; ?>
<?php endif; ?>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/" class="mb_ttl back">Назад</a></div></div></div>
  </div></div></div></div></div>
</div>
