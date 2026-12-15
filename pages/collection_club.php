<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Поиск частей</div></div></div>

<?php if (empty($members)): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_14 p10 c_gray">
      Ни у кого в клубе пока нет этой части (<?=htmlspecialchars($partName)?>)
    </div></div></div></div></div>
  </div>
<?php else: ?>
  <?php foreach ($members as $m): ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <div class="item">
          <div class="fl">
            <div class="ib collection_cont">
              <div class="collection_item item_icon" style="background-image:url('<?=$partImg?>');"></div>
              <div class="collection_count"><?=$m['count']?></div>
            </div>
          </div>
          <div class="text_item">
            <span class="span1">
              <span class="orange_dark2 ib">Игрок: </span>
              <a class="pet_name tdu" href="/view_profile?pet_id=<?=$m['user_id']?>"><?=htmlspecialchars($m['name'])?></a>
            </span>
            <span class="orange_dark2 font_14">
              Количество: <?=$m['count']?>
            </span>
            <span class="span2 nomin">
              <a href="/send?pet_id=<?=$m['user_id']?>" class="ib mt2 mb3 view_profile2">Написать</a>
            </span>
          </div>
        </div>
      </div></div></div></div></div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
	<div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/collection?id=<?=$colId?>" class="mb_ttl back">Назад в Коллекцию</a></div></div></div>
</div></div></div></div></div>
