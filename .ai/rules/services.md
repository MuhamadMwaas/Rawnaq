---
paths:
  - app/Services/CartService.php
---

# Services

## CartService::current() persists the signed-in user cart (never firstOrNew)
CartService::current() must return a PERSISTED cart for signed-in users (firstOrCreate, not firstOrNew). firstOrNew returns an unsaved model with id = null when no cart exists, so resolve() sees a non-null Cart, skips create(), and $cart->items()->create() inserts cart_items with cart_id = null (SQL 1048). Guests keep the nullable path (first() returns real null -> create()). Regression test: CartOrderFlowTest::signed_in_user_without_a_cart_can_add_items.
