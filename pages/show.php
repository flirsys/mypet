<?php
  $wonCupBanner = $_SESSION['show_won_cup'] ?? null;
  unset($_SESSION['show_won_cup']);
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Выставка</div>
  </div>
</div>

<?php if (is_array($wonCupBanner) && !empty($wonCupBanner['name'])): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?php if (!empty($wonCupBanner['cup_id'])): ?>
        <img src="/view/image/item/cup<?=(int)$wonCupBanner['cup_id']?>.png" class="price_img" height="28" alt="">
      <?php endif; ?>
      <b>Поздравляем! Вы выиграли кубок «<?=\core\Security::escape($wonCupBanner['name'])?>»!</b>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (isset($win) && $win === true): ?>
  <div class="lplate mt10">
    <div class="wr_c1">
      <div class="wr_c2">
        <div class="wr_c3 c_green p4">
          <span class="succes bold">Поздравляем! Вы победили!</span>
          <br>
          <span id="gold" class="gold">1 МЕСТО</span>
          <br>
          <table class="reward">
            <tbody>
              <tr>
                <td colspan="2">
                  <span><b>Награда:</b></span>
                  <span><img class="price_img" src="/view/image/icons/coin.png" alt=""><?=(int)$win_coin?></span>, <img class="price_img" src="/view/image/icons/expirience.png" alt=""><?=(int)$win_exp?>
                  <?php if (isset($win_j)): ?>
                    , <img class="price_img" src="/view/image/item/jewel<?=(int)$win_j?>.png" height="16" alt=""><?=(int)$win_j_i?>
                  <?php endif; ?>
                  <?php if (isset($win_collection)): ?>
                    , <img class="price_img" src="/view/image/collection/<?=\core\Collection::$definitions[$win_collection['col_id']]['prefix']?>part<?=(int)$win_collection['part_id']?>.png" height="16" alt=""> <?=\core\Security::escape(\core\Collection::$definitions[$win_collection['col_id']]['parts'][$win_collection['part_id']] ?? 'деталь')?>
                  <?php endif; ?>
                </td>
              </tr>
            </tbody>
          </table>
          <br>
          Вы перешли в <?=(int)$me_show['final']?>/3 финала «<?=\core\Security::escape($new_cup['ru'])?>»
          <div class="mt5">
            <a href="/" class="bbtn btn_show">
              <span class="br"><span class="bc plr5">Победа!</span></span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php else: ?>

  <?php if (!empty($error_hearts)): ?>
    <div class="lplate warning mt10">
      <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
        Вам не хватает <img src="/view/image/icons/heart.png" class="price_img" alt=""><?=(int)$error_hearts?> <?=\core\Core::numWord((int)$error_hearts, 'сердечка', 'сердечек', 'сердечек')?>
      </div></div></div>
    </div>
  <?php endif; ?>

  <div class="msg mrg_msg2 mt32">
    <div class="wr_bg">
      <div class="wr_c3 m-3">
        <div class="wr_c4 cntr">
          <?php if (isset($win) && $win === false): ?>
            <div class="ttl mmt">
              <div class="tr">
                <div class="tc">Выставка завершена.</div>
              </div>
            </div>
            <span class="ib mb7 orange_dark2">Вы заняли <b><?=(int)$myPosition?> место</b>. Нужно больше красоты для победы (минимум <?=(int)$need_rating?> рейтинга для 1 места).</span>
            <table class="reward">
              <tbody>
                <tr>
                  <td colspan="2">
                    <span><b>Награда:</b></span>
                    <?php if ($win_coin > 0): ?><img class="price_img" src="/view/image/icons/coin.png" alt=""><?=(int)$win_coin?>, <?php endif; ?>
                    <img class="price_img" src="/view/image/icons/expirience.png" alt=""><?=(int)$win_exp?>
                  </td>
                </tr>
              </tbody>
            </table>
            <div class="mt5">
              <a href="/" class="bbtn btn_show">
                <span class="br"><span class="bc plr5">На главную</span></span>
              </a>
            </div>
          <?php else: ?>
            <div class="ttl mmt">
              <div class="tr">
                <div class="tc"><?=\core\Security::escape($new_cup['ru'])?>, <?=$me_show['final'] < 3 ? ((int)$me_show['final']) . '/3' : 'финал'?></div>
              </div>
            </div>
            <div class="mt5 mb5">
              Рейтинг: <span class="c_orange"><b><?=(int)($me_show['rating'] ?? 0)?></b></span> / <?=(int)$need_rating?>
            </div>
            <span class="c_green">Сейчас вы на <b><?=(int)$show->getPositionById($id, $type, $me_show['final'], $need_rating)?></b> месте</span>

            <?php if ($cooldown > 0):
              $c_min = (int)floor($cooldown / 60);
              $c_sec = (int)($cooldown % 60);
            ?>
              <div class="msg mrg_msg1 mt10 c_brown3">
                <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
                  Выставка отдыхает. До следующего показа: <b><?=sprintf('%02d:%02d', $c_min, $c_sec)?></b>
                </div></div></div></div></div>
              </div>
              <div class="mt10">
                <a href="/" class="bbtn btn_show">
                  <span class="br"><span class="bc plr5">Домой</span></span>
                </a>
              </div>
            <?php else: ?>
              <?php if (($me_show['go'] ?? 0) == 0): ?>
                <div class="mt10">
                  <a href="/show?go" class="bbtn btn_show">
                    <span class="br">
                      <span class="bc plr5">Участвовать за <img class="price_img" src="/view/image/icons/heart.png" alt=""><?=(int)$new_cup['heart']?></span>
                    </span>
                  </a>
                </div>
              <?php else: ?>
                <div class="mt5">
                  <a href="/show?go" class="bbtn btn_show">
                    <span class="br"><span class="bc plr5">Соревноваться (+<?=(int)$core->user['beauty']?>)</span></span>
                  </a>
                </div>
              <?php endif; ?>
            <?php endif; ?>

            <?php if ($cooldown == 0): ?>
              <span class="c_lbrown ib pt2">Осталось показов: <?=($me_show['go'] ?? 0) == 1 ? max(0, 5 - (int)$cup[0]) : 5?> из 5</span>
            <?php endif; ?>
            <br>
            <table class="tlist mt5">
              <tbody>
                <tr class="c_black tlheader">
                  <td>Место</td>
                  <td>Имя</td>
                  <td>Рейтинг</td>
                </tr>

                <?php
                  $page_num_end = 1;
                  if ($page_num > 1) {
                    $table = $show->getPage($type, $me_show['final'], (int)$page_num, $need_rating);
                    $page_num_end = $page_num;
                  } else {
                    $pageNumber = $show->getPageById($id, $type, $me_show['final'], $need_rating);
                    if ($pageNumber === -1) {
                      echo '<tr><td colspan="3">Запись не найдена</td></tr>';
                      $table = [];
                    } else {
                      $table = $show->getPage($type, $me_show['final'], $pageNumber, $need_rating);
                      $page_num_end = $pageNumber;
                    }
                  }
                  $place = ($page_num_end - 1) * 10 + 1;
                  foreach ($table as $row) {
                    $rowName = $row['user_name'] ?? ($core->getUser($row['id'], null, false)['name'] ?? 'Игрок');
                    echo '<tr' . ((int)$row['id'] === (int)$id ? ' class="c_orange"' : '') . '>';
                    echo '<td>' . $place++ . '</td>';
                    echo '<td class="best_name">' . \core\Security::escape($rowName) . '</td>';
                    echo '<td>' . (int)$row['rating'] . '</td>';
                    echo '</tr>';
                  }
                ?>
              </tbody>
            </table>
            <?=$core::renderPagination($page_num_end, $maxpage)?>
            <span class="c_lbrown ib pt2">Для победы в этой номинации нужно набрать <?=(int)$need_rating?> рейтинга</span>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_small td_un">
    <div class="center">
      <span>Сегодня получено </span>
      <span><img class="price_img" src="/view/image/icons/coin.png" alt=""><?=(int)$me_show['coin']?></span>
      <span> из <?=(int)$coins?>.</span>
    </div>
    <img class="price_img" src="/view/image/icons/beauty.png" alt=""><?=(int)$core->user['beauty']?> красоты даёт +<?=(int)$core->user['beauty']?> рейтинга за показ.
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/" class="mb_ttl back"><span>Домой</span></a>
    </div></div></div>
  </div></div></div></div></div>
</div>
