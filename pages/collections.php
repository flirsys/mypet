<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Мои Коллекции</div></div></div>

<div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <a class="online_link1" href="/collections">Коллекции</a> <img src="/view/img/ico16-separator.png" class="mlr5 vm" width="16" height="16" alt="|">
        <a class="online_link0" href="/artifacts">Артефакты</a>
    </div></div></div></div></div>
</div>

<?php if (!empty($success)): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr succes font_14 p5">
      <?=htmlspecialchars($success)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr warning font_14 p5">
      <?=htmlspecialchars($error)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<?php foreach ($collections as $cid => $col): ?>
<div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <div class="text_jewel">
            <span class="span1">
                <div class="cup center">
                    <a class="ib" href="/collection?id=<?=$cid?>"><?=htmlspecialchars($col['name'])?></a> (<?=$col['ownedCount']?> из 8)
                    <div class="mt3"><a href="/collection?id=<?=$cid?>">
                        <?php for ($p = 1; $p <= 8; $p++): ?>
                            <?php $part = $col['parts'][$p]; ?>
                            <div class="ib collection_cont">
                                <div class="collection_item" style="background-image:url('<?=$part['has'] ? $part['img'] : $part['grayImg']?>');"></div>
                                <?php if ($part['count'] > 0): ?>
                                    <div class="collection_count"><?=$part['count']?></div>
                                <?php endif; ?>
                            </div>
                            <?php if ($p === 4): ?><br><?php endif; ?>
                        <?php endfor; ?>
                    </a></div>
                </div>
            </span>
            <span class="span2">
                <div class="center">
                    <?php if ($col['canAssemble']): ?>
                        <a href="/collections?collect=<?=$cid?>" class="bbtn mt5 mb5"><span class="br"><span class="bc">Собрать</span></span></a>
                    <?php endif; ?>
                </div>
            </span>
        </div>
    </div></div></div></div></div>
</div>
<?php endforeach; ?>

<div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left">
        <ul>
            <li>Собери все части коллекции для получения артефакта</li>
            <li>Части коллекций можно найти в сундуках и на выставках</li>
        </ul>
    </div></div></div></div></div>
</div>

<div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/collection_changer" class="mb_ttl exchange">Обмен Коллекциями</a></div></div></div>
    </div></div></div></div></div>
</div>
