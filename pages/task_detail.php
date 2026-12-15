<?php
$rewardParts = [];
if (!empty($task['reward_coin']))  $rewardParts[] = '<img class="price_img" src="/view/image/icons/coin.png" alt="">' . (int)$task['reward_coin'];
if (!empty($task['reward_heart'])) $rewardParts[] = '<img class="price_img" src="/view/image/icons/heart.png" alt="">' . $core->formatNumber((int)$task['reward_heart']);
if (!empty($task['reward_exp']))   $rewardParts[] = '<img class="price_img" src="/view/image/icons/expirience.png" alt="">' . (int)$task['reward_exp'];
$detailPct = $progress['total'] > 0 ? min(100, (int)round(($progress['completed'] / $progress['total']) * 100)) : 0;
?>

<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><?=$isMedal ? 'Медали' : 'Задания'?></div>
  </div>
</div>

<?php if ($success): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="succes"><?=htmlspecialchars($success)?></span>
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

<!-- COMPACT 3-ZONE SUMMARY CARD -->
<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
    <div class="ui_row">
      <?php $detailIco = is_file(DIR . '/view/image/item/' . $task['icon'] . '.png') ? $task['icon'] : 'medal1'; ?>
      <div class="ui_row_ico">
        <img class="task_img" src="/view/image/item/<?=htmlspecialchars($detailIco)?>.png" alt="">
      </div>
      <div class="ui_row_body">
        <div class="ui_row_title green_dark"><?=htmlspecialchars($task['title'])?></div>
        <?php if ($isMedal && !empty($task['bonus_text'])): ?>
          <div class="ui_row_sub succes bold"><?=htmlspecialchars($task['bonus_text'])?></div>
        <?php elseif (!empty($task['description'])): ?>
          <div class="ui_row_sub"><?=htmlspecialchars($task['description'])?></div>
        <?php endif; ?>
        <?php if (!empty($rewardParts)): ?>
          <div class="ui_row_sub">Награда: <?=implode(', ', $rewardParts)?></div>
        <?php endif; ?>
        <?php if ($claimed): ?>
          <div class="ui_row_sub succes bold"><img class="price_img" src="/view/image/icons/ok.png" alt=""> Награда получена</div>
        <?php else: ?>
          <div class="prg pdark blue mt2 mb2">
            <div class="end"><div class="rate" style="width:<?=$detailPct?>%;"><div class="rr"><div class="rl"></div></div></div></div>
          </div>
          <div class="ui_row_sub">Прогресс: <b><?=$progress['completed']?> из <?=$progress['total']?></b></div>
        <?php endif; ?>
      </div>
    </div>
  </div></div></div></div></div>
</div>

<!-- REQUIREMENTS CARD (1-to-1 mpets.mobi, compact rows) -->
<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 small" style="padding: 8px 10px;">
    <div class="succes font_14 bold mb5">Для получения <?=$isMedal ? 'медали' : 'награды'?> требуется:</div>
    <div class="hr mb5"></div>

    <?php foreach ($progress['requirements'] as $idx => $req): ?>
      <div class="ui_row_meta_line pt3 pb3">
        <span class="orange_dark2 font_13 bold left"><?=htmlspecialchars($req['title'])?></span>
        <span class="nowrap">
          <?php if ($req['is_done']): ?>
            <span class="succes bold"><img class="price_img" src="/view/image/icons/ok.png" alt=""> Готово</span>
          <?php else: ?>
            <span class="c_gray"><b><?=$req['current']?></b> / <?=$req['target']?></span>
          <?php endif; ?>
        </span>
      </div>
      <?php if ($idx < count($progress['requirements']) - 1): ?>
        <div class="hr4"></div>
      <?php endif; ?>
    <?php endforeach; ?>
  </div></div></div></div></div>
</div>

<!-- CLAIM REWARD BUTTON -->
<?php if ($progress['is_all_done'] && !$claimed): ?>
  <div class="cntr mt10">
    <form action="/task_detail?id=<?=(int)$task['id']?>" method="POST">
      <?=\core\Security::csrfField()?>
      <input type="hidden" name="claim" value="1">
      <button type="submit" class="bbtn_submit">
        <span class="bbtn mt5 mb5"><span class="br"><span class="bc">Забрать награду!</span></span></span>
      </button>
    </form>
  </div>
<?php endif; ?>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/task" class="mb_ttl back">Назад к заданиям</a>
    </div></div></div>
  </div></div></div></div></div>
</div>
