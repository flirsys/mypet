<?php
  $colIsOther = !empty($isOther) && !empty($targetUser);
  $colTargetId = $colIsOther ? (int)$targetUser['id'] : 0;
  $colTabSuffix = $colIsOther ? ('?id=' . $colTargetId) : '';
  $colFlashOk = $_SESSION['flash_ok'] ?? null;
  $colFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $okMsg = !empty($success) ? $success : $colFlashOk;
  $errMsg = !empty($error) ? $error : $colFlashErr;
?>
<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc"><?=$colIsOther ? ('Коллекции — ' . \core\Security::escape($targetUser['name'])) : 'Мои коллекции'?></div></div></div>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 tab_bar">
    <a class="online_link1" href="/collections<?=$colTabSuffix?>">Коллекции</a>
    <img src="/view/img/ico16-separator.png" class="mlr5 vm" width="16" height="16" alt="|">
    <a class="online_link0" href="/artifacts<?=$colTabSuffix?>">Артефакты</a>
  </div></div></div></div></div>
</div>

<?php if (!empty($okMsg)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
      <?=\core\Security::escape($okMsg)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($errMsg)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
      <?=\core\Security::escape($errMsg)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php foreach ($collections as $cid => $col): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr">
      <div class="font_15 bold mb3">
        <?php if ($colIsOther): ?>
          <span class="c_orange4"><?=\core\Security::escape($col['name'])?></span>
        <?php else: ?>
          <a class="ib c_orange4" href="/collection?id=<?=(int)$cid?>"><?=\core\Security::escape($col['name'])?></a>
        <?php endif; ?>
        <span class="c_brown3 font_13">(<?=(int)$col['ownedCount']?> из 8)</span>
      </div>
      <div class="collection_parts_grid">
        <?php for ($p = 1; $p <= 8; $p++): $part = $col['parts'][$p]; ?>
          <?php if ($colIsOther): ?>
            <span class="collection_part_slot" title="<?=\core\Security::escape($part['name'])?>">
              <span class="collection_item" style="background-image:url('<?=$part['has'] ? $part['img'] : $part['grayImg']?>');"></span>
              <?php if ($part['count'] > 0): ?><span class="collection_count"><?=(int)$part['count']?></span><?php endif; ?>
            </span>
          <?php else: ?>
            <a class="collection_part_slot tdn" href="/collection?id=<?=(int)$cid?>" title="<?=\core\Security::escape($part['name'])?>">
              <span class="collection_item" style="background-image:url('<?=$part['has'] ? $part['img'] : $part['grayImg']?>');"></span>
              <?php if ($part['count'] > 0): ?><span class="collection_count"><?=(int)$part['count']?></span><?php endif; ?>
            </a>
          <?php endif; ?>
        <?php endfor; ?>
      </div>
      <?php if (!$colIsOther && !empty($col['canAssemble'])): ?>
        <div class="cntr mt5">
          <a href="/collections?collect=<?=(int)$cid?>" class="bbtn"><span class="br"><span class="bc">Собрать</span></span></a>
        </div>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>
<?php endforeach; ?>

<div class="msg mrg_msg1 mt10 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left font_12">
    <ul>
      <li>Соберите все 8 частей коллекции для получения или улучшения артефакта (+25 к красоте за уровень).</li>
      <li>Части коллекций выпадают на Выставках, Прогулках (На озеро — 100%), в Снежках, Скачках (1 место), Марафонах и на 7-й день серии входов.</li>
    </ul>
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <?php if (!$colIsOther): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/collection_changer" class="mb_ttl exchange"><span>Обмен коллекциями</span></a></div></div></div>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/profile" class="mb_ttl back"><span>Назад</span></a></div></div></div>
    <?php else: ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_profile?pet_id=<?=$colTargetId?>" class="mb_ttl back"><span>Назад к профилю</span></a></div></div></div>
    <?php endif; ?>
  </div></div></div></div></div>
</div>
