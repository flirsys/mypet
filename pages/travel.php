<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">
      <span class="orange_dark">Прогулки</span>
    </div>
  </div>
</div>

<?php if ($win != false): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1">
      <div class="wr_c2">
        <div class="wr_c3 p4">
          <span class="succes"><b>Прогулка завершена!</b></span>
          <br>
          <span class="succes mt7 ib"><b>Награда:</b></span>
          <span class="succes">
            <img class="price_img" src="/view/image/icons/expirience.png" alt=""><?=(int)$win['exp']?>
            <?php if (!empty($win['coins'])): ?>
              , <img class="price_img" src="/view/image/icons/coin.png" alt=""><?=(int)$win['coins']?>
            <?php endif; ?>
            <?php if (!empty($win['jewel_id'])): ?>
              <br><span class="c_green">Найден камень: <img class="price_img" src="/view/image/item/jewel<?=(int)$win['jewel_id']?>.png" height="16" alt=""><b><?=\core\Security::escape($win['jewel_name'])?></b>!</span>
            <?php endif; ?>
            <?php if (!empty($win['part_name'])): ?>
              <br><span class="c_green">Найдена деталь коллекции: <b><?=\core\Security::escape($win['part_name'])?></b>!</span>
            <?php endif; ?>
            <div class="mt5">
              <a href="/travel" class="bbtn mt5">
                <span class="br"><span class="bc">Гулять дальше</span></span>
              </a>
            </div>
          </span>
        </div>
      </div>
    </div>
  </div>

<?php elseif ($time_t != ''): ?>
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_small">
      <img src="/view/image/action/travel.jpg" alt="Прогулка">
      <br>
      <span class="orange_dark2 mt5 ib">Ваш питомец гуляет</span>
      <br>
      <span class="green_dark">До конца прогулки осталось <?=\core\Security::escape($time_t)?></span>
      <div class="mt10">
        <a href="/travel" class="bbtn"><span class="br"><span class="bc">Обновить</span></span></a>
      </div>
    </div></div></div></div></div>
  </div>

<?php else: ?>
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      На прогулках питомец получает опыт и может находить ценные вещи. Чем дольше прогулка, тем больше награда!
    </div></div></div></div></div>
  </div>

  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_small">
      <img src="/view/image/action/travel.jpg" alt="Прогулки">
      <div class="travel_route_list">
        <div class="travel_route_card">
          <div class="travel_route_info">
            <div class="travel_route_title">В парк</div>
            <div class="travel_route_meta">
              <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/expirience.png" alt="">2 часа</span>
              <span class="c_gray">Быстрый опыт</span>
            </div>
          </div>
          <a href="/travel?go=1" class="bbtn"><span class="br"><span class="bc">Отправить</span></span></a>
        </div>
        <div class="travel_route_card">
          <div class="travel_route_info">
            <div class="travel_route_title">В город</div>
            <div class="travel_route_meta">
              <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/expirience.png" alt="">3 часа</span>
              <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/coin.png" alt="">Монеты</span>
            </div>
          </div>
          <a href="/travel?go=2" class="bbtn"><span class="br"><span class="bc">Отправить</span></span></a>
        </div>
        <div class="travel_route_card">
          <div class="travel_route_info">
            <div class="travel_route_title">На пикник</div>
            <div class="travel_route_meta">
              <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/expirience.png" alt="">4 часа</span>
              <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/diamond.png" alt="">Шанс самоцвета</span>
            </div>
          </div>
          <a href="/travel?go=3" class="bbtn"><span class="br"><span class="bc">Отправить</span></span></a>
        </div>
        <div class="travel_route_card">
          <div class="travel_route_info">
            <div class="travel_route_title">На озеро</div>
            <div class="travel_route_meta">
              <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/expirience.png" alt="">8 часов</span>
              <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/collection.png" alt="">100% деталь</span>
            </div>
          </div>
          <a href="/travel?go=4" class="bbtn"><span class="br"><span class="bc">Отправить</span></span></a>
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_12">
      Чем выше уровень питомца, тем больше опыта и монет он приносит с прогулок.
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/" class="mb_ttl back"><span>Назад</span></a>
    </div></div></div>
  </div></div></div></div></div>
</div>
