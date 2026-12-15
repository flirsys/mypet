<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc"><?=htmlspecialchars($col['name'])?></div></div></div>

<?php for ($p = 1; $p <= 8; $p++): ?>
  <?php $part = $col['parts'][$p]; ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="item">
        <div class="fl">
          <a class="ib" href="/collection_club?col_id=<?=$cid?>&amp;id=<?=$p?>&amp;club=1">
            <div class="ib collection_cont">
              <div class="collection_item item_icon" style="background-image:url('<?=$part['img']?>');"></div>
              <?php if ($part['count'] > 0): ?>
                <div class="collection_count"><?=$part['count']?></div>
              <?php endif; ?>
            </div>
          </a>
        </div>
        <div class="text_item">
          <span class="span1">
            <span class="darkgreen_link"><a class="ib" href="/collection_club?col_id=<?=$cid?>&amp;id=<?=$p?>&amp;club=1"><?=htmlspecialchars($part['name'])?></a></span>
            <span class="c_brown3 font_14">
              часть коллекции
            </span>
          </span>
          <span class="span2 nomin">
            <?php if (!empty($clubId)): ?>
              Есть у <a class="view_profile2" href="/collection_club?col_id=<?=$cid?>&amp;id=<?=$p?>&amp;club=1"><?=($clubCounts[$p] ?? 0)?> игроков</a> в клубе
            <?php else: ?>
              Вступите в клуб для обмена частями
            <?php endif; ?>
          </span>
        </div>
      </div>
    </div></div></div></div></div>
  </div>
<?php endfor; ?>

<div class="msg mrg_msg1 mt5 c_brown3">
	<div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left">
		<ul>
      <li>Собери все части коллекции для получения уникального артефакта</li>
      <li>Артефакт "<?=htmlspecialchars($col['artifact'])?>" дает +2 к красоте за каждый уровень</li>
      <li>Части коллекций можно найти в сундуках и на выставках</li>
    </ul>
  </div></div></div></div></div>
</div>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/collections" class="mb_ttl back">Назад в Коллекции</a></div></div></div>
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/collection_changer" class="mb_ttl exchange">Обмен Коллекциями</a></div></div></div>
</div></div></div></div></div>
