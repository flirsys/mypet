<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc"><?=\core\Security::escape($col['name'])?></div></div></div>

<?php for ($p = 1; $p <= 8; $p++):
  $part = $col['parts'][$p];
  $clubCnt = (int)($clubCounts[$p] ?? 0);
?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <a class="ui_row_ico ico_plain tdn" href="/collection_club?col_id=<?=(int)$cid?>&amp;id=<?=$p?>&amp;club=1">
          <span class="collection_part_slot">
            <span class="collection_item" style="background-image:url('<?=$part['img']?>');"></span>
            <?php if ($part['count'] > 0): ?>
              <span class="collection_count"><?=(int)$part['count']?></span>
            <?php endif; ?>
          </span>
        </a>
        <div class="ui_row_body">
          <div class="ui_row_title">
            <a class="darkgreen_link" href="/collection_club?col_id=<?=(int)$cid?>&amp;id=<?=$p?>&amp;club=1"><?=\core\Security::escape($part['name'])?></a>
          </div>
          <div class="ui_row_sub">
            <?php if (!empty($clubId)): ?>
              Есть у <a class="darkgreen_link" href="/collection_club?col_id=<?=(int)$cid?>&amp;id=<?=$p?>&amp;club=1"><?=$clubCnt?> <?=\core\Core::numWord($clubCnt, 'игрока', 'игроков', 'игроков')?></a> в клубе
            <?php else: ?>
              Вступите в клуб для обмена частями
            <?php endif; ?>
          </div>
        </div>
        <div class="ui_row_act">
          <span class="font_12 <?=$part['count'] > 0 ? 'c_green bold' : 'c_gray'?>">У вас: <?=(int)$part['count']?></span>
        </div>
      </div>
    </div></div></div></div></div>
  </div>
<?php endfor; ?>

<div class="msg mrg_msg1 mt5 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left font_12">
    <ul>
      <li>Соберите все 8 частей коллекции для получения уникального артефакта.</li>
      <li>Артефакт «<?=\core\Security::escape($col['artifact'])?>» даёт <b>+25 к красоте</b> за каждый уровень (до 25 уровня).</li>
      <li>Части коллекций выпадают на Выставках, Прогулках (На озеро — 100%), в Снежках, Скачках (1 место), Марафонах и на 7-й день серии входов.</li>
    </ul>
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/collection_changer" class="mb_ttl exchange"><span>Обмен коллекциями</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/collections" class="mb_ttl back"><span>Назад в коллекции</span></a></div></div></div>
  </div></div></div></div></div>
</div>
