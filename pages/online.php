<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Питомцы онлайн</div>
  </div>
</div>

<?php if (!empty($msg)): ?>
  <div class="msg mrg_msg1 mt10 c_green">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p10">
      <?=htmlspecialchars($msg)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <a class="<?=$isClubOnly ? 'online_link0' : 'online_link1'?>" href="/online<?=!empty($clubBack) ? '?club_back=' . $clubBack : ''?>">Все</a>
    <img src="/view/img/ico16-separator.png" class="mlr5" width="16" height="16" alt="|">
    <a class="<?=$isClubOnly ? 'online_link1' : 'online_link0'?>" href="/online?club=true<?=!empty($clubBack) ? '&amp;club_back=' . $clubBack : ''?>">Без клуба</a>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14 left cntr">
    <table class="tlist mt5 mb10">
      <tbody>
        <tr class="c_black tlheader">
          <td>Имя</td>
          <td><?=$isClubOnly ? 'Рейтинг' : 'Уровень'?></td>
        </tr>
        <?php if (empty($list)): ?>
          <tr>
            <td colspan="2" class="cntr p10 c_gray">Игроков не найдено</td>
          </tr>
        <?php else: ?>
          <?php foreach ($list as $pet): ?>
            <tr>
              <td class="left">
                <img class="price_img" src="/view/image/avatar_s<?=$pet['pet']?>.png?v=2" alt="">
                <a class="c_brown3 td_un" href="/view_profile?pet_id=<?=$pet['id']?>"><?=htmlspecialchars($pet['name'])?></a>
                <?php if ($canInvite && $isClubOnly && $pet['id'] != $myId): ?>
                  <a href="/invite?pet_id=<?=$pet['id']?>&amp;back=<?=$clubBack?>" title="Пригласить в клуб">
                    <img src="/view/image/icons/plus.png" height="16" class="price_img" alt="+">
                  </a>
                <?php endif; ?>
              </td>
              <td class="cntr">
                <?=$isClubOnly ? ($pet['beauty'] ?? $pet['level']) : $pet['level']?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>

    <?php
      $queryParts = [];
      if ($isClubOnly) $queryParts[] = 'club=true';
      if (!empty($clubBack)) $queryParts[] = 'club_back=' . $clubBack;
      $basePgn = '/online' . (!empty($queryParts) ? '?' . implode('&amp;', $queryParts) : '');
    ?>
    <?=$core::renderPagination($page_num, $maxpage, $basePgn)?>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt10 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    Список активных игроков за последние 10 минут
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn">
      <div class="mb_r">
        <div class="mb_c">
          <a href="/search_pet?back=1" class="mb_ttl search">Поиск питомца</a>
        </div>
      </div>
    </div>
    <?php if (!empty($clubBack)): ?>
      <div class="mbtn">
        <div class="mb_r">
          <div class="mb_c">
            <a href="/reception?id=<?=$clubBack?>" class="mb_ttl back">Назад в клуб</a>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div></div></div></div></div>
</div>