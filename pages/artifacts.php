<?php
  $artIsOther = !empty($isOther) && !empty($targetUser);
  $artTargetId = $artIsOther ? (int)$targetUser['id'] : 0;
  $artTabSuffix = $artIsOther ? ('?id=' . $artTargetId) : '';
  $artFlashOk = $_SESSION['flash_ok'] ?? null;
  $artFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $okMsg = !empty($success) ? $success : $artFlashOk;
  $errMsg = !empty($error) ? $error : $artFlashErr;
?>
<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc"><?=$artIsOther ? ('Артефакты: ' . \core\Security::escape($targetUser['name'])) : 'Мои артефакты'?></div></div></div>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 tab_bar">
    <a class="online_link0" href="/collections<?=$artTabSuffix?>">Коллекции</a>
    <img src="/view/img/ico16-separator.png" class="mlr5 vm" width="16" height="16" alt="|">
    <a class="online_link1" href="/artifacts<?=$artTabSuffix?>">Артефакты</a>
  </div></div></div></div></div>
</div>

<?php if (!empty($okMsg)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($okMsg)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($errMsg)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($errMsg)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php foreach ($artifacts as $cid => $art): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <div class="ui_row_ico">
          <img src="<?=$art['isAssembled'] ? $art['img'] : $art['grayImg']?>" alt="">
        </div>
        <div class="ui_row_body">
          <div class="ui_row_title green_dark">
            <span><?=\core\Security::escape($art['name'])?></span>
          </div>
          <div class="ui_row_sub">
            <?php if ($art['isAssembled']): ?>
              <span class="stat_pair">
                <span class="lvl_badge green"><img class="price_img" src="/view/image/icons/level.png" alt=""><?=(int)$art['level']?> / <?=(int)$art['maxLevel']?></span>
                <span class="stat_pair_item">+<img class="price_img" src="/view/image/icons/beauty.png" alt=""><b><?=(int)$art['beauty']?></b></span>
              </span>
            <?php else: ?>
              <div class="mb2"><span class="lvl_badge muted">Не собран</span></div>
              <div>Коллекция: <?=\core\Security::escape($art['collName'])?></div>
            <?php endif; ?>
          </div>
        </div>
        <div class="ui_row_act">
          <?php if (!$artIsOther && !empty($art['canUpgrade'])): ?>
            <a href="/artifacts?collect=<?=(int)$cid?>" class="bbtn">
              <span class="br"><span class="bc"><?=$art['isAssembled'] ? 'Улучшить' : 'Собрать'?></span></span>
            </a>
          <?php elseif ($art['isAssembled'] && $art['level'] >= $art['maxLevel']): ?>
            <span class="lvl_badge green">Макс.</span>
          <?php elseif (!$artIsOther): ?>
            <a href="/collection?id=<?=(int)$cid?>" class="ui_row_link"><span>К коллекции</span><img src="/view/image/icons/right.png" width="12" height="12" alt=""></a>
          <?php endif; ?>
        </div>
      </div>
    </div></div></div></div></div>
  </div>
<?php endforeach; ?>

<div class="msg mrg_msg1 mt5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_13">
    Артефакты дают +<img class="price_img" src="/view/image/icons/beauty.png" alt=""><b><?=(int)$totalBeauty?></b> к красоте.
    <?php if (!$artIsOther): ?>
      Собирай <a href="/collections">коллекции</a> и усиливай артефакты!
    <?php endif; ?>
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <?php if (!$artIsOther): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/collection_changer" class="mb_ttl exchange"><span>Обмен коллекциями</span></a></div></div></div>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/profile" class="mb_ttl back"><span>Назад</span></a></div></div></div>
    <?php else: ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_profile?pet_id=<?=$artTargetId?>" class="mb_ttl back"><span>Назад к профилю</span></a></div></div></div>
    <?php endif; ?>
  </div></div></div></div></div>
</div>
