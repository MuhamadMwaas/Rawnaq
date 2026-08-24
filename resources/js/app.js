/* =====================================================================
   RAWNAQ — Storefront interactions (vanilla JS)
   Adapted from templates/src/main.js: same data-* contracts, but the
   cart is server-backed via JSON endpoints (spec §9) and the wishlist
   merges localStorage into the DB at login.
   ===================================================================== */
(() => {
  "use strict";

  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];

  const CSRF = document.querySelector('meta[name="csrf-token"]')?.content;
  const LOCALE = document.documentElement.lang.split("-")[0];
  const CURRENCY_LABEL = document.body.dataset.currencyLabel || "";

  const api = async (url, options = {}) => {
    const res = await fetch(url, {
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": CSRF,
        Accept: "application/json",
      },
      ...options,
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) throw Object.assign(new Error(data.message || "error"), { data });
    return data;
  };

  const cartUrl = (...parts) => `/${LOCALE}/cart/api/${parts.filter(Boolean).join("/")}`;

  /* ---------------- Store (localStorage — wishlist for guests) ---------------- */
  const store = {
    get(key, fallback) {
      try { return JSON.parse(localStorage.getItem(key)) ?? fallback; }
      catch { return fallback; }
    },
    set(key, value) { localStorage.setItem(key, JSON.stringify(value)); },
  };

  /* ---------------- Cart (server-backed) ---------------- */
  let cartState = { items: [], count: 0, subtotal: 0 };

  const money = (n) => new Intl.NumberFormat("en-US").format(n) + " " + CURRENCY_LABEL;

  const cart = {
    items() { return cartState.items; },
    count() { return cartState.count; },
    subtotal() { return cartState.subtotal; },

    refresh() {
      return api(cartUrl())
        .then((state) => { cartState = state; renderAll(); })
        .catch(() => {});
    },

    add(payload, btn) {
      return api(cartUrl("items"), {
        method: "POST",
        body: JSON.stringify(payload),
      })
        .then((state) => {
          cartState = state;
          renderAll();
          toast(`"${payload.name}" ${ADD_TO_CART_MSG}`);
          if (btn?.dataset.openCart === "true") openOverlay($("#mini-cart"));
        })
        .catch((err) => {
          toast(err.data?.message || GENERIC_ERROR_MSG);
        });
    },

    update(itemId, qty) {
      return api(cartUrl("items", itemId), {
        method: "PATCH",
        body: JSON.stringify({ quantity: qty }),
      })
        .then((state) => { cartState = state; renderAll(); })
        .catch((err) => {
          toast(err.data?.message || GENERIC_ERROR_MSG);
          this.refresh();
        });
    },

    remove(itemId) {
      return api(cartUrl("items", itemId), { method: "DELETE" })
        .then((state) => { cartState = state; renderAll(); toast(REMOVED_MSG); })
        .catch(() => {});
    },
  };

  const ADD_TO_CART_MSG = "أُضيف إلى السلة";
  const REMOVED_MSG = "أُزيل من السلة";
  const GENERIC_ERROR_MSG = "حدث خطأ — حاول مجدداً";

  /* ---------------- Wishlist (localStorage + merge at login) ---------------- */
  const wishlist = {
    key: "rawnaq_wishlist",
    ids() { return store.get(this.key, []); },
    has(id) { return this.ids().includes(String(id)); },
    count() { return this.ids().length; },
    toggle(id) {
      id = String(id);
      let ids = this.ids();
      const added = !ids.includes(id);
      ids = added ? [...ids, id] : ids.filter((x) => x !== id);
      store.set(this.key, ids);
      wishlist.render();
      // Logged-in users mirror every change to the DB.
      fetch(`/${LOCALE}/wishlist/sync`, {
        method: "POST",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": CSRF, Accept: "application/json" },
        body: JSON.stringify({ product_ids: ids.map(Number).filter(Boolean) }),
      }).catch(() => {});
      toast(added ? "أُضيف إلى المفضلة" : "أُزيل من المفضلة");
    },
    syncFromServer(ids) {
      if (!Array.isArray(ids)) return;
      const local = new Set(this.ids());
      ids.forEach((id) => local.add(String(id)));
      store.set(this.key, [...local]);
      wishlist.render();
    },
    render() {
      $$(".js-wish-count").forEach((el) => {
        el.textContent = this.count();
        el.toggleAttribute("data-empty", this.count() === 0);
      });
      $$("[data-fav]").forEach((b) => b.classList.toggle("is-active", wishlist.has(b.dataset.fav)));
    },
  };

  /* ---------------- Rendering ---------------- */
  function lineMeta(i) {
    return [i.size && `${SIZE_PREFIX}${i.size}`, i.color].filter(Boolean).join(" · ");
  }
  const SIZE_PREFIX = "مقاس ";

  function renderBadges() {
    $$(".js-cart-count").forEach((el) => {
      el.textContent = cart.count();
      el.toggleAttribute("data-empty", cart.count() === 0);
    });
  }

  function renderMiniCart() {
    const wrap = $("#mini-cart-items");
    if (!wrap) return;
    const items = cart.items();
    $("#mini-cart-empty")?.classList.toggle("hidden", items.length > 0);
    $("#mini-cart-footer")?.classList.toggle("hidden", items.length === 0);
    wrap.innerHTML = items.map((i) => `
      <div class="flex gap-4 py-4 border-b border-line last:border-0">
        <img src="${i.img}" alt="" width="64" height="85" class="w-16 rounded-lg object-cover bg-sage-mist">
        <div class="min-w-0 flex-1">
          <p class="truncate text-sm font-bold">${i.name}</p>
          <p class="mt-0.5 text-xs text-muted">${lineMeta(i)}</p>
          <div class="mt-2 flex items-center justify-between gap-2">
            <span class="text-sm font-extrabold text-sage">${money(i.price * i.qty)}</span>
            <span class="qty !h-9">
              <button type="button" class="!h-9 !w-8" data-mini-qty="${i.item_id}" data-delta="-1" aria-label="-">−</button>
              <span class="!h-9 w-7 grid place-items-center text-xs font-bold">${i.qty}</span>
              <button type="button" class="!h-9 !w-8" data-mini-qty="${i.item_id}" data-delta="1" aria-label="+">+</button>
            </span>
          </div>
        </div>
        <button type="button" class="self-start p-1 text-muted hover:text-sale cursor-pointer" data-mini-remove="${i.item_id}" aria-label="${REMOVED_MSG}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
      </div>`).join("");
    const sub = $("#mini-cart-subtotal");
    if (sub) sub.textContent = money(cart.subtotal());
  }

  function renderCartPage() {
    const wrap = $("#cart-page-items");
    if (!wrap) return;
    const items = cart.items();
    $("#cart-page-content")?.classList.toggle("hidden", items.length === 0);
    $("#cart-page-empty")?.classList.toggle("hidden", items.length !== 0);
    wrap.innerHTML = items.map((i) => `
      <div class="grid gap-4 border-b border-line py-5 last:border-0 sm:grid-cols-[1fr_auto_auto] sm:items-center sm:gap-6">
        <div class="flex gap-4">
          <a href="/${LOCALE}/product/${i.slug}" class="shrink-0"><img src="${i.img}" alt="" width="80" height="107" class="w-20 rounded-xl object-cover bg-sage-mist"></a>
          <div class="min-w-0">
            <p class="text-sm font-bold leading-snug">${i.name}</p>
            <p class="code-chip mt-1">${i.code}</p>
            <p class="mt-1 text-xs text-muted">${lineMeta(i)}</p>
            <p class="mt-1 text-xs text-muted">${UNIT_PRICE_LABEL}: ${money(i.price)}</p>
          </div>
        </div>
        <span class="qty w-fit">
          <button type="button" data-mini-qty="${i.item_id}" data-delta="-1" aria-label="-">−</button>
          <input type="number" value="${i.qty}" min="1" max="99" inputmode="numeric" aria-label="${QTY_LABEL}" class="pointer-events-none" readonly>
          <button type="button" data-mini-qty="${i.item_id}" data-delta="1" aria-label="+">+</button>
        </span>
        <div class="flex items-center justify-between sm:block sm:text-end">
          <strong class="font-extrabold text-sage">${money(i.price * i.qty)}</strong>
          <button type="button" class="ms-4 p-1 align-middle text-muted hover:text-sale cursor-pointer sm:ms-0 sm:mt-2 sm:block" data-mini-remove="${i.item_id}" aria-label="${REMOVED_MSG}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
          </button>
        </div>
      </div>`).join("");
    const sub = money(cart.subtotal());
    const st = $("#cart-subtotal"), tt = $("#cart-total");
    if (st) st.textContent = sub;
    if (tt) tt.textContent = sub;
  }

  function renderCheckoutReview() {
    const wrap = $("#checkout-review");
    if (!wrap) return;
    const items = cart.items();
    $("#checkout-empty")?.classList.toggle("hidden", items.length > 0);
    $("#checkout-form-wrap")?.classList.toggle("hidden", items.length === 0);
    wrap.innerHTML = items.map((i) => `
      <div class="flex items-center gap-3">
        <img src="${i.img}" alt="" width="48" height="64" class="w-12 rounded-lg object-cover bg-sage-mist">
        <div class="min-w-0 flex-1">
          <p class="truncate text-xs font-bold">${i.name}</p>
          <p class="mt-0.5 text-[11px] text-muted">${[i.size, i.color].filter(Boolean).join(" · ")} ×${i.qty}</p>
        </div>
        <strong class="text-xs font-extrabold">${money(i.price * i.qty)}</strong>
      </div>`).join("");
    const cnt = $("#checkout-count"), st = $("#checkout-subtotal"), tt = $("#checkout-total");
    if (cnt) cnt.textContent = String(cart.count());
    if (st) st.textContent = money(cart.subtotal());
    if (tt) tt.textContent = money(cart.subtotal());
  }

  const UNIT_PRICE_LABEL = "سعر القطعة";
  const QTY_LABEL = "الكمية";

  function renderAll() {
    renderBadges();
    renderMiniCart();
    renderCartPage();
    renderCheckoutReview();
  }

  /* ---------------- Toast ---------------- */
  let toastTimer;
  function toast(message) {
    let el = $("#toast");
    if (!el) {
      el = document.createElement("div");
      el.id = "toast";
      el.setAttribute("role", "status");
      el.className =
        "fixed bottom-6 left-1/2 z-[90] -translate-x-1/2 rounded-full bg-ink px-6 py-3 text-sm font-semibold text-cream shadow-lift transition-all duration-300 opacity-0 translate-y-3 pointer-events-none";
      document.body.appendChild(el);
    }
    el.textContent = message;
    requestAnimationFrame(() => el.classList.remove("opacity-0", "translate-y-3"));
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => el.classList.add("opacity-0", "translate-y-3"), 2600);
  }

  /* ---------------- Overlays / drawers ---------------- */
  function openOverlay(el) {
    el?.classList.remove("hidden");
    requestAnimationFrame(() => el?.classList.add("is-open"));
    document.body.style.overflow = "hidden";
  }
  function closeOverlay(el) {
    el?.classList.remove("is-open");
    document.body.style.overflow = "";
    setTimeout(() => el?.classList.add("hidden"), 300);
  }

  document.addEventListener("click", (e) => {
    const opener = e.target.closest("[data-open]");
    if (opener) {
      const target = $(opener.dataset.open);
      openOverlay(target);
      if (target === $("#mini-cart")) cart.refresh();
      return;
    }
    const closer = e.target.closest("[data-close]");
    if (closer) {
      closeOverlay(closer.closest(".overlay"));
      return;
    }
    if (e.target.classList.contains("overlay") || e.target.classList.contains("scrim")) {
      closeOverlay(e.target.closest(".overlay"));
    }
  });
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") $$(".overlay.is-open").forEach(closeOverlay);
  });

  /* ---------------- Header scroll state ---------------- */
  const header = $(".site-header");
  if (header) {
    const onScroll = () => header.classList.toggle("is-scrolled", window.scrollY > 24);
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  /* ---------------- Scroll reveal ---------------- */
  const revealEls = $$("[data-reveal]");
  if (revealEls.length && "IntersectionObserver" in window) {
    const io = new IntersectionObserver(
      (entries) => entries.forEach((en) => {
        if (en.isIntersecting) { en.target.classList.add("is-revealed"); io.unobserve(en.target); }
      }),
      { threshold: 0.12 }
    );
    revealEls.forEach((el) => io.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add("is-revealed"));
  }

  /* ---------------- Carousels (RTL-aware) ---------------- */
  $$("[data-carousel-prev], [data-carousel-next]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const rail = $(btn.dataset.carouselPrev || btn.dataset.carouselNext);
      if (!rail) return;
      const back = btn.hasAttribute("data-carousel-prev") ? -1 : 1;
      const rtl = document.documentElement.dir === "rtl";
      rail.scrollBy({
        left: Math.round(rail.clientWidth * 0.8) * back * (rtl ? -1 : 1),
        behavior: "smooth",
      });
    });
  });

  /* ---------------- Add to cart (server call) ---------------- */
  document.addEventListener("click", (e) => {
    const btn = e.target.closest("[data-add-to-cart]");
    if (!btn) return;

    const d = btn.dataset;
    const qtyInput = d.qtySource ? $(d.qtySource) : null;
    const qty = qtyInput ? parseInt(qtyInput.value, 10) || 1 : 1;

    if (d.requireSize === "true" && !$("#selected-size")?.value) {
      toast(CHOOSE_SIZE_MSG);
      $(".size-box:not(.is-out) input")?.focus();
      return;
    }
    const size = $("#selected-size")?.value || d.size || "";
    const color = $("#selected-color")?.value || d.color || "";
    const variantId = $("#selected-size")?.dataset.variantId || d.variant || null;

    btn.disabled = true;
    cart.add(
      {
        product_id: Number(d.id),
        variant_id: variantId ? Number(variantId) : null,
        quantity: qty,
        name: d.name,
        code: d.code,
        img: d.img,
        size, color,
      },
      btn,
    ).finally(() => { btn.disabled = false; });
  });

  const CHOOSE_SIZE_MSG = "اختر المقاس أولاً";

  /* ---------------- Mini cart / cart page actions ---------------- */
  document.addEventListener("click", (e) => {
    const qtyBtn = e.target.closest("[data-mini-qty]");
    if (qtyBtn) {
      const itemId = qtyBtn.dataset.miniQty;
      const item = cart.items().find((i) => String(i.item_id) === String(itemId));
      if (!item) return;
      cart.update(itemId, Math.max(1, Math.min(99, item.qty + +qtyBtn.dataset.delta)));
      return;
    }
    const rm = e.target.closest("[data-mini-remove]");
    if (rm) cart.remove(rm.dataset.miniRemove);
  });

  /* ---------------- Wishlist hearts ---------------- */
  document.addEventListener("click", (e) => {
    const fav = e.target.closest("[data-fav]");
    if (fav) wishlist.toggle(fav.dataset.fav);
  });

  /* ---------------- Product gallery ---------------- */
  const galleryMain = $("#gallery-main");
  if (galleryMain) {
    $$("[data-gallery-thumb]").forEach((t) => {
      t.addEventListener("click", () => {
        galleryMain.src = t.dataset.full || t.src;
        galleryMain.alt = t.alt || "";
        $$("[data-gallery-thumb]").forEach((x) => {
          const active = x === t;
          x.classList.toggle("ring-2", active);
          x.classList.toggle("ring-sage", active);
          x.classList.toggle("opacity-60", !active && x.tagName === "BUTTON");
        });
      });
    });
    $$("[name='color']").forEach((sw) => {
      sw.addEventListener("change", () => {
        const label = sw.closest("label");
        const img = label?.dataset.img;
        $("#selected-color").value = sw.value;
        $("#color-name").textContent = sw.value;
        if (img) {
          galleryMain.src = img;
          const mainThumb = $('[data-gallery-thumb][data-role="main"]');
          if (mainThumb) mainThumb.dataset.full = img;
        }
      });
    });
    $$("[name='size']").forEach((sb) => {
      sb.addEventListener("change", () => {
        $("#selected-size").value = sb.value;
        $("#selected-size").dataset.variantId = sb.dataset.variantId || "";
        const out = sb.closest("label").dataset.out === "true";
        const hint = $("#size-hint");
        hint?.classList.toggle("hidden", true);
        if (out) {
          if (hint) {
            hint.textContent = `${sb.value} ${SIZE_OUT_SUFFIX}`;
            hint.classList.remove("hidden");
          }
          $("#add-to-cart-btn").disabled = true;
        } else {
          $("#add-to-cart-btn").disabled = false;
        }
      });
    });
  }

  const SIZE_OUT_SUFFIX = "نفدت كميته. اختر مقاساً آخر أو اسألنا على واتساب.";

  /* ---------------- Quantity steppers (product page) ---------------- */
  $$("[data-qty-step]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const input = $(btn.dataset.qtyStep);
      if (!input) return;
      const delta = +btn.dataset.delta;
      input.value = Math.max(1, Math.min(99, (parseInt(input.value, 10) || 1) + delta));
      input.dispatchEvent(new Event("change"));
    });
  });

  /* ---------------- Price range (filters sidebar) ---------------- */
  const rangeMin = $("#price-min"), rangeMax = $("#price-max");
  if (rangeMin && rangeMax) {
    const fill = $("#price-fill"), outMin = $("#price-min-out"), outMax = $("#price-max-out");
    const MAX = +rangeMax.max;
    const sync = () => {
      let lo = Math.min(+rangeMin.value, +rangeMax.value - 1000);
      let hi = Math.max(+rangeMax.value, +rangeMin.value + 1000);
      rangeMin.value = lo; rangeMax.value = hi;
      const p = (v) => (v / MAX) * 100;
      fill.style.insetInlineStart = p(lo) + "%";
      fill.style.insetInlineEnd = 100 - p(hi) + "%";
      outMin.textContent = new Intl.NumberFormat("en-US").format(lo);
      outMax.textContent = new Intl.NumberFormat("en-US").format(hi);
      $("#filter-price-min").value = lo;
      $("#filter-price-max").value = hi;
    };
    rangeMin.addEventListener("input", sync);
    rangeMax.addEventListener("input", sync);
    sync();
  }

  /* ---------------- Filters → URL params (spec §7) ---------------- */
  $$(".js-filter-form").forEach((form) => {
    form.addEventListener("change", () => {
      form.submit();
    });
  });

  /* ---------------- Copy to clipboard ---------------- */
  document.addEventListener("click", (e) => {
    const cp = e.target.closest("[data-copy]");
    if (!cp) return;
    navigator.clipboard?.writeText(cp.dataset.copy).then(
      () => toast(COPIED_MSG),
      () => toast(COPY_FAILED_MSG),
    );
  });

  const COPIED_MSG = "تم النسخ";
  const COPY_FAILED_MSG = "تعذّر النسخ";

  /* ---------------- Thanks page: auto-open WhatsApp once ---------------- */
  const waAuto = $("[data-wa-auto]");
  if (waAuto) {
    setTimeout(() => window.open(waAuto.href, "_blank"), 2500);
  }

  /* ---------------- Init ---------------- */
  cart.refresh();

  // Merge guest wishlist from the logged-in account snapshot when present.
  const serverWishlist = document.body.dataset.serverWishlist;
  if (serverWishlist) {
    try { wishlist.syncFromServer(JSON.parse(serverWishlist)); } catch {}
  }
  wishlist.render();

  window.rawnaq = { cart, wishlist };
})();
