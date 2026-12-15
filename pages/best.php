<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Рейтинг лучших</div>
  </div>
</div>

<!-- UNIFIED NATIVE TAB BAR -->
<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 tab_bar">
    <a class="<?=$tab === 'pets' ? 'online_link1' : 'online_link0'?>" href="/best">Питомцы</a>
    <span class="tab_sep">|</span>
    <a class="<?=$tab === 'club' ? 'online_link1' : 'online_link0'?>" href="/best?club=true">Клубы</a>
    <span class="tab_sep">|</span>
    <a class="<?=$tab === 'charm' ? 'online_link1' : 'online_link0'?>" href="/best?charm=true">Снежки</a>
    <span class="tab_sep">|</span>
    <a class="<?=$tab === 'races' ? 'online_link1' : 'online_link0'?>" href="/best?races=true">Скачки</a>
  </div></div></div></div></div>
</div>

<?php if ($tab === 'pets'): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <table class="players tlist font_14 td_un" style="width: 100%;">
        <tbody>
          <tr class="c_black tlheader">
            <td>Место</td>
            <td class="left">Имя</td>
            <td>Уровень</td>
          </tr>
          <?php if (empty($list)): ?>
            <tr><td colspan="3" class="cntr p10 c_gray">Питомцев пока нет</td></tr>
          <?php else: ?>
            <?php
              $rank = ($page_num - 1) * $perPage;
              foreach ($list as $item):
                $rank++;
                $isMe = ((int)$item['id'] === (int)$core->user['id']);
                $isOnline = (time() - (int)($item['online_time'] ?? 0)) < 300;
            ?>
              <tr class="<?=$isMe ? 'me_row' : ''?>">
                <td class="cntr">
                  <?php if ($rank <= 3): ?>
                    <img class="price_img" src="/view/image/icons/award-<?=$rank?>.png" alt="<?=$rank?>">
                  <?php else: ?>
                    <?=$rank?>
                  <?php endif; ?>
                </td>
                <td class="left">
                  <img class="price_img" src="<?=\core\Races::getSmallAvatar((int)($item['pet'] ?? 1))?>" alt="">
                  <a class="c_brown3 bold" href="/profile?id=<?=(int)$item['id']?>"><?=htmlspecialchars($item['name'])?></a>
                  <?php if ($isOnline): ?>
                    <img class="price_img" src="/view/image/icons/online.png" alt="">
                  <?php endif; ?>
                </td>
                <td class="cntr">
                  <img class="price_img" src="/view/image/icons/level.png" alt="">
                  <b><?=(int)$item['level']?></b>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>

      <?= \core\Core::renderPagination($page_num, $maxPage, '/best') ?>

      <?php if (isset($myRank) && $myRank > 0): ?>
        <div class="cntr font_13 mt5 pt5" style="border-top: 1px dotted rgba(177,71,0,0.2);">
          Ваше место в рейтинге: <span class="bold green_dark"><?=$myRank?></span>
        </div>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>

<?php elseif ($tab === 'club'): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 td_un">
      <table class="players tlist font_14" style="width: 100%;">
        <tbody>
          <tr class="c_black tlheader">
            <td>Место</td>
            <td class="left">Название</td>
            <td>Уровень</td>
          </tr>
          <?php if (empty($list)): ?>
            <tr><td colspan="3" class="cntr p10 c_gray">Клубов пока нет</td></tr>
          <?php else: ?>
            <?php
              $rank = ($page_num - 1) * $perPage;
              foreach ($list as $item):
                $rank++;
            ?>
              <tr>
                <td class="cntr">
                  <?php if ($rank <= 3): ?>
                    <img class="price_img" src="/view/image/icons/award-<?=$rank?>.png" alt="<?=$rank?>">
                  <?php else: ?>
                    <?=$rank?>
                  <?php endif; ?>
                </td>
                <td class="left best_clubs">
                  <img class="price_img" src="/view/image/icons/club2.png" alt="">
                  <a href="/club?id=<?=(int)$item['id']?>" class="c_brown3 bold"><?=htmlspecialchars($item['name'])?></a>
                </td>
                <td class="cntr">
                  <img class="price_img" src="/view/image/icons/level.png" alt="">
                  <b><?=(int)$item['level']?></b>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>

      <?= \core\Core::renderPagination($page_num, $maxPage, '/best?club=true') ?>
    </div></div></div></div></div>
  </div>

<?php elseif ($tab === 'charm'): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <table class="players tlist font_14 td_un" style="width: 100%;">
        <tbody>
          <tr class="c_black tlheader">
            <td>Место</td>
            <td class="left">Питомец</td>
            <td>Рейтинг</td>
            <td>Игры</td>
          </tr>
          <?php if (empty($list)): ?>
            <tr><td colspan="4" class="cntr p10 c_gray">В снежки еще никто не играл</td></tr>
          <?php else: ?>
            <?php
              $rank = ($page_num - 1) * $perPage;
              foreach ($list as $item):
                $rank++;
                $isMe = ((int)$item['user_id'] === (int)$core->user['id']);
            ?>
              <tr class="<?=$isMe ? 'me_row' : ''?>">
                <td class="cntr">
                  <?php if ($rank <= 3): ?>
                    <img class="price_img" src="/view/image/icons/award-<?=$rank?>.png" alt="<?=$rank?>">
                  <?php else: ?>
                    <?=$rank?>
                  <?php endif; ?>
                </td>
                <td class="left">
                  <img class="price_img" src="<?=\core\Races::getSmallAvatar((int)($item['pet'] ?? 1))?>" alt="">
                  <a class="c_brown3 bold" href="/profile?id=<?=(int)$item['user_id']?>"><?=htmlspecialchars($item['name'])?></a>
                </td>
                <td class="cntr">
                  <img src="/view/image/event/snow.png" class="price_img" alt="">
                  <span class="orange_dark2 bold"><?=(int)$item['rating']?></span>
                </td>
                <td class="cntr c_gray"><?=(int)$item['games_total']?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>

      <?= \core\Core::renderPagination($page_num, $maxPage, '/best?charm=true') ?>
    </div></div></div></div></div>
  </div>

<?php else: ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <table class="players tlist font_14 td_un" style="width: 100%;">
        <tbody>
          <tr class="c_black tlheader">
            <td>Место</td>
            <td class="left">Питомец</td>
            <td>Рейтинг</td>
            <td>Забеги</td>
          </tr>
          <?php if (empty($list)): ?>
            <tr><td colspan="4" class="cntr p10 c_gray">В скачках еще никто не участвовал</td></tr>
          <?php else: ?>
            <?php
              $rank = ($page_num - 1) * $perPage;
              foreach ($list as $item):
                $rank++;
                $isMe = ((int)$item['user_id'] === (int)$core->user['id']);
            ?>
              <tr class="<?=$isMe ? 'me_row' : ''?>">
                <td class="cntr">
                  <?php if ($rank <= 3): ?>
                    <img class="price_img" src="/view/image/icons/award-<?=$rank?>.png" alt="<?=$rank?>">
                  <?php else: ?>
                    <?=$rank?>
                  <?php endif; ?>
                </td>
                <td class="left">
                  <img class="price_img" src="<?=\core\Races::getSmallAvatar((int)($item['pet'] ?? 1))?>" alt="">
                  <a class="c_brown3 bold" href="/profile?id=<?=(int)$item['user_id']?>"><?=htmlspecialchars($item['name'])?></a>
                </td>
                <td class="cntr">
                  <img src="/view/image/icons/horse.png" width="14" height="14" class="price_img" alt="">
                  <span class="orange_dark2 bold"><?=(int)$item['rating']?></span>
                </td>
                <td class="cntr c_gray"><?=(int)$item['games_total']?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>

      <?= \core\Core::renderPagination($page_num, $maxPage, '/best?races=true') ?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>
