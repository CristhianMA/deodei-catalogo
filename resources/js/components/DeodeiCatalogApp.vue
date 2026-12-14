<template>
  <div class="min-h-screen bg-white text-neutral-950 flex flex-col">
    <!-- Barra superior -->
    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-neutral-200">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 min-w-[50px]">
          <span class="text-lg sm:text-xl font-black tracking-[0.22em] text-black uppercase select-none">
            DEODEI
          </span>
          <span class="hidden sm:inline-block text-xs tracking-wider text-neutral-500 border-l border-neutral-300 pl-3">
            Beauty For Life
          </span>
        </div>

        <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-neutral-700">
          <a href="#nosotros" class="hover:text-black transition">Nosotros</a>
          <a href="#catalogo" class="hover:text-black transition">Catálogo</a>
          <a href="#filosofia" class="hover:text-black transition">Fórmula Botánica</a>
          <a href="#contacto" class="hover:text-black transition">Contacto</a>
        </nav>

        <a
          :href="buildWhatsAppUrl(null, 'personal')"
          target="_blank"
          rel="noopener noreferrer"
          class="inline-flex items-center gap-2 rounded-full bg-[#669966] hover:bg-[#558555] text-white text-xs sm:text-sm font-semibold px-4 py-2 transition shrink-0"
        >
          <span>Pedir por WhatsApp</span>
        </a>
      </div>
    </header>

    <!-- Hero principal -->
    <section class="border-b border-neutral-200 bg-gradient-to-b from-neutral-50 to-white">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-14">
        <div class="inline-flex flex-wrap items-center gap-2 rounded-full bg-[#669966]/15 text-[#2f522f] px-3.5 py-1 text-xs font-semibold">
          <span>Cosmética Capilar Botánica</span>
          <span>•</span>
          <span>Libre de Sulfatos y Parabenos</span>
          <span>•</span>
          <span>Cruelty Free</span>
        </div>

        <h1 class="mt-4 text-3xl sm:text-5xl font-black tracking-tight text-black max-w-3xl leading-tight">
          Cuidado capilar orgánico con activos botánicos reales.
        </h1>

        <p class="mt-3 text-base sm:text-lg text-neutral-600 max-w-2xl">
          Explora nuestras líneas y tratamientos diseñados para fortalecer, hidratar, reconstruir y proteger el cabello. Si deseas adquirir algún producto, te atendemos directamente por WhatsApp.
        </p>

        <div class="mt-6 flex flex-wrap items-center gap-3">
          <a
            href="#catalogo"
            class="inline-flex items-center justify-center rounded-lg bg-black hover:bg-neutral-800 text-white text-sm font-semibold px-5 py-3 transition"
          >
            Explorar catálogo
          </a>
          <a
            :href="buildWhatsAppUrl(null, 'salon')"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center justify-center rounded-lg border border-neutral-300 hover:border-black text-neutral-900 text-sm font-semibold px-5 py-3 transition"
          >
            Atención a salones y distribuidores
          </a>
        </div>
      </div>
    </section>

    <!-- Quiénes somos y qué buscamos -->
    <section id="nosotros" class="border-b border-neutral-200 bg-white">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
          <div class="lg:col-span-7">
            <p class="text-xs font-bold uppercase tracking-widest text-[#669966]">
              Quiénes somos
            </p>
            <h2 class="mt-1.5 text-2xl sm:text-3xl font-black tracking-tight text-black">
              Una marca mexicana enfocada en el cuidado real de tu cabello.
            </h2>
            <p class="mt-3 text-sm sm:text-base text-neutral-600 leading-relaxed">
              En <strong class="text-black">{{ settings?.brand_name || 'DEODEI Beauty For Life' }}</strong> desarrollamos tratamientos capilares de inspiración botánica pensados tanto para el cuidado diario en casa como para el trabajo profesional en salón. Buscamos ofrecer fórmulas confiables, transparentes en sus activos y accesibles, acompañando a cada persona para que elija el tratamiento que su cabello realmente necesita.
            </p>
          </div>

          <div class="lg:col-span-5 bg-neutral-50 rounded-2xl border border-neutral-200 p-5 sm:p-6">
            <p class="text-xs font-bold uppercase tracking-wider text-black">
              Lo que queremos que sepas
            </p>
            <ul class="mt-3.5 space-y-2.5 text-sm text-neutral-700">
              <li class="flex items-start gap-2.5">
                <span class="mt-1.5 h-2 w-2 rounded-full bg-[#669966] shrink-0"></span>
                <span><strong class="text-black">Este sitio es tu catálogo guía:</strong> revisa líneas, presentaciones y activos botánicos, y pide o cotiza directamente por WhatsApp.</span>
              </li>
              <li class="flex items-start gap-2.5">
                <span class="mt-1.5 h-2 w-2 rounded-full bg-[#669966] shrink-0"></span>
                <span><strong class="text-black">Qué buscamos:</strong> que recuperes fuerza, hidratación, brillo y salud capilar sin recurrir a sulfatos ni parabenos.</span>
              </li>
              <li class="flex items-start gap-2.5">
                <span class="mt-1.5 h-2 w-2 rounded-full bg-[#669966] shrink-0"></span>
                <span><strong class="text-black">Trato cercano y claro:</strong> te orientamos según tu tipo de cabello o las necesidades de tu estética o salón.</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- Catálogo y filtros -->
    <main id="catalogo" class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-10">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pb-6 border-b border-neutral-200">
        <div>
          <h2 class="text-2xl font-bold text-black">Catálogo de Productos</h2>
          <p class="text-sm text-neutral-500 mt-0.5">
            Filtra por necesidad capilar o busca por ingrediente o tratamiento.
          </p>
        </div>

        <div class="w-full lg:w-80">
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Buscar (ej. romero, caída, matizante, suero)..."
            class="w-full rounded-lg border border-neutral-300 px-3.5 py-2 text-sm text-black placeholder:text-neutral-400 focus:outline-none focus:border-black"
          />
        </div>
      </div>

      <!-- Filtros por línea / necesidad -->
      <div class="mt-5 flex flex-wrap gap-2">
        <button
          type="button"
          @click="selectedLine = 'all'"
          :class="[
            'px-4 py-2 rounded-full text-xs sm:text-sm font-semibold border transition cursor-pointer',
            selectedLine === 'all'
              ? 'bg-black text-white border-black'
              : 'bg-white text-neutral-700 border-neutral-300 hover:border-black'
          ]"
        >
          Todas las líneas ({{ allProductsCount }})
        </button>

        <button
          v-for="line in lines"
          :key="line.id"
          type="button"
          @click="selectedLine = line.slug"
          :class="[
            'px-4 py-2 rounded-full text-xs sm:text-sm font-semibold border transition cursor-pointer',
            selectedLine === line.slug
              ? 'bg-[#669966] text-white border-[#669966]'
              : 'bg-white text-neutral-700 border-neutral-300 hover:border-[#669966]'
          ]"
        >
          {{ line.name }}
          <span class="opacity-80 ml-1">({{ line.products_count ?? 0 }})</span>
        </button>
      </div>

      <!-- Estado de carga -->
      <div v-if="loading" class="py-16 text-center text-neutral-500 text-sm">
        Cargando catálogo de Deodei Cosmetics...
      </div>

      <!-- Sin resultados -->
      <div
        v-else-if="filteredProducts.length === 0"
        class="mt-8 rounded-xl border border-dashed border-neutral-300 p-10 text-center"
      >
        <p class="text-base font-semibold text-neutral-800">No encontramos productos con ese filtro.</p>
        <p class="text-sm text-neutral-500 mt-1">Intenta limpiar la búsqueda o seleccionar otra línea capilar.</p>
        <button
          type="button"
          @click="resetFilters"
          class="mt-4 inline-flex items-center rounded-lg bg-black text-white text-xs font-semibold px-4 py-2 cursor-pointer"
        >
          Ver todo el catálogo
        </button>
      </div>

      <!-- Grid de productos -->
      <div v-else class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <article
          v-for="product in filteredProducts"
          :key="product.id"
          class="rounded-2xl border border-neutral-200 bg-white p-5 flex flex-col justify-between hover:border-neutral-400 transition"
        >
          <div>
            <!-- Imagen real si está cargada; si no, vista previa de ejemplo -->
            <div
              v-if="product.image_url"
              class="mb-4 h-36 rounded-xl border border-neutral-100 bg-neutral-100 overflow-hidden flex items-center justify-center"
            >
              <img
                :src="product.image_url"
                :alt="product.name"
                class="w-full h-full object-cover object-center"
              />
            </div>
            <div
              v-else
              class="mb-4 h-36 rounded-xl border border-neutral-100 flex flex-col items-center justify-center p-4 text-center relative overflow-hidden"
              :style="{
                background: `linear-gradient(135deg, ${product.line?.accent_color || '#669966'}18 0%, ${product.line?.accent_color || '#669966'}08 100%)`
              }"
            >
              <svg
                class="w-10 h-10 mb-1.5"
                viewBox="0 0 48 48"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
                aria-hidden="true"
              >
                <rect
                  x="15"
                  y="11"
                  width="18"
                  height="31"
                  rx="5"
                  :fill="product.line?.accent_color || '#669966'"
                  fill-opacity="0.18"
                  :stroke="product.line?.accent_color || '#669966'"
                  stroke-width="2.2"
                />
                <rect
                  x="19"
                  y="5"
                  width="10"
                  height="6"
                  rx="2"
                  :fill="product.line?.accent_color || '#669966'"
                />
                <path
                  d="M24 21C20.5 21 18 23.6 18 27C18 30.8 24 35 24 35C24 35 30 30.8 30 27C30 23.6 27.5 21 24 21Z"
                  :fill="product.line?.accent_color || '#669966'"
                  fill-opacity="0.85"
                />
              </svg>
              <span class="text-[11px] font-semibold text-neutral-700 line-clamp-1">
                {{ product.name }}
              </span>
              <span class="text-[10px] text-neutral-400 mt-0.5">
                Imagen de ejemplo • Fórmula botánica
              </span>
            </div>

            <div class="flex items-center justify-between gap-2">
              <span
                class="inline-block text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full text-white"
                :style="{ backgroundColor: product.line?.accent_color || '#669966' }"
              >
                {{ product.line?.name }}
              </span>
              <span v-if="product.presentations" class="text-xs font-medium text-neutral-500">
                {{ product.presentations }}
              </span>
            </div>

            <h3 class="mt-3 text-lg font-bold text-black leading-snug">
              {{ product.name }}
            </h3>

            <p v-if="product.subtitle" class="mt-1 text-sm text-neutral-600">
              {{ product.subtitle }}
            </p>

            <div v-if="product.hair_or_concern" class="mt-3 text-xs text-neutral-700 bg-neutral-50 rounded-lg px-3 py-2">
              <span class="font-semibold text-black">Ideal para:</span> {{ product.hair_or_concern }}
            </div>

            <div v-if="product.active_ingredients" class="mt-3 text-xs text-neutral-600">
              <span class="font-semibold text-neutral-800">Activos botánicos:</span>
              <p class="mt-0.5 line-clamp-2">{{ product.active_ingredients }}</p>
            </div>
          </div>

          <div class="mt-5 pt-4 border-t border-neutral-100 flex items-center gap-2">
            <button
              type="button"
              @click="openModal(product)"
              class="flex-1 rounded-lg border border-neutral-300 hover:border-black text-neutral-900 text-xs sm:text-sm font-semibold py-2.5 px-3 transition cursor-pointer"
            >
              Ver detalle
            </button>

            <a
              :href="buildWhatsAppUrl(product, 'personal')"
              target="_blank"
              rel="noopener noreferrer"
              class="flex-1 text-center rounded-lg bg-[#669966] hover:bg-[#558555] text-white text-xs sm:text-sm font-semibold py-2.5 px-3 transition"
            >
              Pedir por WhatsApp
            </a>
          </div>
        </article>
      </div>
    </main>

    <!-- Sección de Fórmula Botánica y respaldo -->
    <section id="filosofia" class="border-t border-neutral-200 bg-neutral-50">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-14">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 pb-8 border-b border-neutral-200">
          <div>
            <p class="text-xs font-bold uppercase tracking-widest text-[#669966]">
              Fórmula Botánica
            </p>
            <h2 class="mt-1.5 text-2xl sm:text-3xl font-black tracking-tight text-black">
              Ciencia botánica y cuidado consciente en cada fórmula.
            </h2>
            <p class="mt-2 text-sm text-neutral-600 max-w-2xl">
              Combinamos extractos vegetales, aceites naturales y activos enfocados en el equilibrio del cuero cabelludo y la fibra capilar.
            </p>
          </div>

          <div class="flex flex-wrap gap-2 text-[11px] font-bold uppercase tracking-wider">
            <span class="px-3 py-1.5 rounded-full bg-white border border-neutral-200 text-neutral-800">
              0% Sulfatos
            </span>
            <span class="px-3 py-1.5 rounded-full bg-white border border-neutral-200 text-neutral-800">
              0% Parabenos
            </span>
            <span class="px-3 py-1.5 rounded-full bg-[#669966]/15 border border-[#669966]/30 text-[#244224]">
              Cruelty Free
            </span>
          </div>
        </div>

        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
          <div class="bg-white rounded-2xl p-6 border border-neutral-200 flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#669966]/15 text-[#2f522f] font-black text-sm">
                  22+
                </span>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#669966]">
                  Trayectoria Familiar
                </span>
              </div>
              <h3 class="mt-4 text-lg font-bold text-black">Años de experiencia</h3>
              <p class="mt-2 text-sm text-neutral-600 leading-relaxed">
                Respaldo de una empresa mexicana dedicada a la cosmética capilar orgánica, enfocada en el bienestar integral del cabello y el cuero cabelludo.
              </p>
            </div>
            <p class="mt-5 pt-3 border-t border-neutral-100 text-xs font-semibold text-neutral-800">
              Fórmulas probadas en uso diario y profesional
            </p>
          </div>

          <div class="bg-white rounded-2xl p-6 border border-neutral-200 flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#2B517A]/15 text-[#2B517A] font-black text-sm">
                  BOT
                </span>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#2B517A]">
                  Fórmulas Limpias
                </span>
              </div>
              <h3 class="mt-4 text-lg font-bold text-black">Sin sulfatos ni parabenos</h3>
              <p class="mt-2 text-sm text-neutral-600 leading-relaxed">
                Extractos y aceites botánicos seleccionados para nutrir, fortalecer y dar brillo a la fibra capilar sin agresiones químicas innecesarias.
              </p>
            </div>
            <p class="mt-5 pt-3 border-t border-neutral-100 text-xs font-semibold text-neutral-800">
              Respetuosas con cabello teñido, alisado o sensible
            </p>
          </div>

          <div class="bg-white rounded-2xl p-6 border border-neutral-200 flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between gap-2">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#9A2A29]/15 text-[#9A2A29] font-black text-sm">
                  WA
                </span>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#9A2A29]">
                  Atención Directa
                </span>
              </div>
              <h3 class="mt-4 text-lg font-bold text-black">Asesoría personalizada</h3>
              <p class="mt-2 text-sm text-neutral-600 leading-relaxed">
                Resuelve dudas sobre qué fórmula elegir según tu tipo de cabello, necesidad o requerimiento de salón directamente por WhatsApp.
              </p>
            </div>
            <p class="mt-5 pt-3 border-t border-neutral-100 text-xs font-semibold text-neutral-800">
              Atención para consumo personal, estética y mayoreo
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer y canales oficiales -->
    <footer id="contacto" class="bg-black text-white">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div>
          <p class="text-lg font-black tracking-[0.2em] uppercase">DEODEI</p>
          <p class="text-sm text-neutral-400 mt-1">
            {{ settings?.brand_name || 'DEODEI Beauty For Life' }} • Cosmética Capilar Botánica
          </p>
          <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-xs text-neutral-300">
            <span v-if="settings?.instagram_handle">Instagram: {{ settings.instagram_handle }}</span>
            <span v-if="settings?.facebook_name">Facebook: {{ settings.facebook_name }}</span>
            <span v-if="settings?.email">Correo: {{ settings.email }}</span>
            <span v-if="settings?.contact_phone">Tel: {{ settings.contact_phone }}</span>
          </div>
        </div>

        <a
          :href="buildWhatsAppUrl(null, 'personal')"
          target="_blank"
          rel="noopener noreferrer"
          class="inline-flex items-center justify-center rounded-lg bg-[#669966] hover:bg-[#558555] text-white text-sm font-semibold px-5 py-3 transition self-start md:self-auto"
        >
          Contactar por WhatsApp
        </a>
      </div>
    </footer>

    <!-- Modal de detalle de producto -->
    <div
      v-if="activeProduct"
      class="fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4"
      @click.self="closeModal"
    >
      <div class="bg-white text-neutral-900 rounded-2xl max-w-xl w-full p-6 shadow-xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-start justify-between gap-4">
          <div>
            <span
              class="inline-block text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full text-white"
              :style="{ backgroundColor: activeProduct.line?.accent_color || '#669966' }"
            >
              {{ activeProduct.line?.name }}
            </span>
            <h3 class="mt-2 text-2xl font-bold text-black">{{ activeProduct.name }}</h3>
            <p v-if="activeProduct.subtitle" class="text-sm text-neutral-600 mt-1">
              {{ activeProduct.subtitle }}
            </p>
          </div>
          <button
            type="button"
            @click="closeModal"
            class="text-neutral-400 hover:text-black text-xl font-bold leading-none px-2 cursor-pointer"
            aria-label="Cerrar"
          >
            ×
          </button>
        </div>

        <div
          v-if="activeProduct.image_url"
          class="mt-4 h-44 rounded-xl border border-neutral-100 bg-neutral-100 overflow-hidden flex items-center justify-center"
        >
          <img
            :src="activeProduct.image_url"
            :alt="activeProduct.name"
            class="w-full h-full object-contain"
          />
        </div>
        <div
          v-else
          class="mt-4 h-32 rounded-xl border border-neutral-100 flex flex-col items-center justify-center p-4 text-center"
          :style="{
            background: `linear-gradient(135deg, ${activeProduct.line?.accent_color || '#669966'}18 0%, ${activeProduct.line?.accent_color || '#669966'}08 100%)`
          }"
        >
          <span
            class="text-xs font-bold uppercase tracking-widest"
            :style="{ color: activeProduct.line?.accent_color || '#669966' }"
          >
            {{ activeProduct.presentations || 'Presentación botánica' }}
          </span>
          <p class="text-sm font-semibold text-neutral-800 mt-1">
            {{ activeProduct.name }}
          </p>
          <p class="text-[11px] text-neutral-500 mt-0.5">
            Vista previa ilustrativa (pendiente fotografía oficial de ficha técnica)
          </p>
        </div>

        <div class="mt-5 space-y-4 text-sm">
          <div v-if="activeProduct.presentations">
            <p class="font-semibold text-black">Presentaciones</p>
            <p class="text-neutral-700 mt-0.5">{{ activeProduct.presentations }}</p>
          </div>

          <div v-if="activeProduct.hair_or_concern">
            <p class="font-semibold text-black">Ideal para</p>
            <p class="text-neutral-700 mt-0.5">{{ activeProduct.hair_or_concern }}</p>
          </div>

          <div v-if="activeProduct.benefits && activeProduct.benefits.length">
            <p class="font-semibold text-black">Beneficios principales</p>
            <ul class="mt-1.5 space-y-1.5 list-disc pl-5 text-neutral-700">
              <li v-for="(benefit, idx) in activeProduct.benefits" :key="idx">
                {{ benefit }}
              </li>
            </ul>
          </div>

          <div v-if="activeProduct.active_ingredients">
            <p class="font-semibold text-black">Activos e ingredientes botánicos</p>
            <p class="text-neutral-700 mt-0.5">{{ activeProduct.active_ingredients }}</p>
          </div>
        </div>

        <div class="mt-6 pt-4 border-t border-neutral-200 flex flex-col sm:flex-row gap-2.5">
          <a
            :href="buildWhatsAppUrl(activeProduct, 'personal')"
            target="_blank"
            rel="noopener noreferrer"
            class="flex-1 text-center rounded-lg bg-[#669966] hover:bg-[#558555] text-white text-sm font-semibold py-3 px-4 transition"
          >
            Pedir este producto por WhatsApp
          </a>
          <a
            :href="buildWhatsAppUrl(activeProduct, 'salon')"
            target="_blank"
            rel="noopener noreferrer"
            class="rounded-lg border border-neutral-300 hover:border-black text-neutral-900 text-sm font-semibold py-3 px-4 text-center transition"
          >
            Consulta para salón
          </a>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';

const loading = ref(true);
const settings = ref(null);
const lines = ref([]);
const products = ref([]);
const selectedLine = ref('all');
const searchQuery = ref('');
const activeProduct = ref(null);

const allProductsCount = computed(() => products.value.length);

const filteredProducts = computed(() => {
  const q = searchQuery.value.trim().toLowerCase();

  return products.value.filter((product) => {
    const matchesLine =
      selectedLine.value === 'all' || product.line?.slug === selectedLine.value;

    if (!matchesLine) return false;
    if (!q) return true;

    const haystack = [
      product.name,
      product.subtitle,
      product.hair_or_concern,
      product.active_ingredients,
      product.line?.name,
      ...(Array.isArray(product.benefits) ? product.benefits : []),
    ]
      .filter(Boolean)
      .join(' ')
      .toLowerCase();

    return haystack.includes(q);
  });
});

function resetFilters() {
  selectedLine.value = 'all';
  searchQuery.value = '';
}

function openModal(product) {
  activeProduct.value = product;
}

function closeModal() {
  activeProduct.value = null;
}

function buildWhatsAppUrl(product = null, mode = 'personal') {
  const rawPhone = settings.value?.whatsapp_number || settings.value?.contact_phone || '529932227028';
  const cleanPhone = String(rawPhone).replace(/\D/g, '');

  let message = '';
  if (product) {
    const lineName = product.line?.name || 'Deodei Cosmetics';
    message =
      mode === 'salon'
        ? `Hola Deodei Cosmetics, me gustaría información y precios para salón/distribuidor sobre: *${product.name}* (${lineName}).`
        : `Hola Deodei Cosmetics, vi en su catálogo web el producto *${product.name}* (${lineName}) y me gustaría recibir asesoría para pedirlo.`;
  } else {
    message =
      mode === 'salon'
        ? 'Hola Deodei Cosmetics, me gustaría recibir información sobre precios y distribución para salón de belleza.'
        : 'Hola Deodei Cosmetics, vi su catálogo en línea y me gustaría recibir asesoría sobre sus productos capilares.';
  }

  return `https://wa.me/${cleanPhone}?text=${encodeURIComponent(message)}`;
}

async function fetchCatalog() {
  loading.value = true;
  try {
    const response = await fetch('/api/catalogo');
    const data = await response.json();
    settings.value = data.settings || null;
    lines.value = data.lines || [];
    products.value = data.products || [];
  } catch (error) {
    console.error('Error cargando el catálogo:', error);
  } finally {
    loading.value = false;
  }
}

onMounted(() => {
  fetchCatalog();
});
</script>
