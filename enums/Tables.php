<?php

namespace app\enums;

use app\components\enums\TablesEnumInterface;
use app\components\traits\EnumToArrayTrait;

enum Tables: string implements TablesEnumInterface
{
    use EnumToArrayTrait;

    /**
     * Таблица корзины. Связывает на момент сборки заказа корзину с пользователем.
     * После оформления заказа пользователь и корзина сохраняются в заказе, а в корзине пользователь обнуляется.
     * Для сборки нового заказа у него будет создана новая корзина.
     * После применения промокода ID промокода привязывается к корзине.
     * При каждом изменении корзины происходит пересчет с учетом промокода.
     */
    case Cart = 'cart';
    /**
     * Таблица связки корзины и товара. Тут же указывается количество товара в корзине.
     */
    case CartProduct = 'cart_product';
    /**
     * Заказ. Хранит в себе пользователя оформившего заказ. Корзину пользователя (отвязанную от пользователя).
     * При оплате сохранит инвойс.
     */
    case Order = 'order';
    /**
     * Оплата.
     */
    case Payment = 'payment';
    /**
     * Карточка товара. Прототип.
     */
    case Product = 'product';
    /**
     * Привязка товара к категориям
     */
    case ProductCategoryProduct = 'product_category_product';
    /**
     * Промокоды. Имеют срок начала, окончания действия и могут иметь минимальную сумму для применения.
     */
    case Promocode = 'promocode';
    /**
     * Скидки на категории товаров.
     */
    case Discount = 'discount';

    /**
     * Данные пользователя
     */
    case Identity = 'identity';

    /**
     * Категории товаров
     */
    case ProductCategory = 'product_category';
    /**
     * Юр.лица
     */
    case Legal = 'legal';
    /**
     * Доставка
     */
    case Delivery = 'delivery';
    /**
     * Подарок
     */
    case Present = 'present';
    case Invoice = 'invoice';
}
