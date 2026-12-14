<template>
  <div class="min-h-screen bg-neutral-50 text-neutral-950">
    <!-- Barra superior -->
    <header class="bg-white border-b border-neutral-200 sticky top-0 z-30">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <span class="text-lg font-black tracking-[0.2em] text-black uppercase">DEODEI</span>
          <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-neutral-100 text-neutral-700 border border-neutral-200">
            Panel de Gestión
          </span>
        </div>

        <a
          href="/"
          class="inline-flex items-center rounded-lg border border-neutral-300 hover:border-black bg-white text-neutral-900 text-xs sm:text-sm font-semibold px-4 py-2 transition"
        >
          Ver catálogo público →
        </a>
      </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
      <!-- Aviso de estado -->
      <div
        v-if="feedback.message"
        :class="[
          'rounded-xl px-4 py-3 text-sm font-medium border flex items-center justify-between gap-4',
          feedback.type === 'error'
            ? 'bg-red-50 text-red-800 border-red-200'
            : 'bg-[#669966]/15 text-[#244224] border-[#669966]/40'
        ]"
      >
        <span>{{ feedback.message }}</span>
        <button type="button" @click="feedback.message = ''" class="text-xs underline cursor-pointer">
          Cerrar
        </button>
      </div>

      <!-- Sección 1: Configuración de WhatsApp y contacto -->
      <section class="bg-white rounded-2xl border border-neutral-200 p-6">
        <div class="border-b border-neutral-100 pb-4">
          <h1 class="text-xl font-bold text-black">1. WhatsApp y Canales Oficiales</h1>
          <p class="text-sm text-neutral-500 mt-0.5">
            Todos los botones de "Pedir por WhatsApp" del catálogo usan este número y datos de contacto.
          </p>
        </div>

        <form @submit.prevent="saveSettings" class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-700 mb-1">
              Nombre de la marca
            </label>
            <input
              v-model="settingsForm.brand_name"
              type="text"
              required
              class="w-full rounded-lg border border-neutral-300 px-3.5 py-2 text-sm focus:outline-none focus:border-black"
            />
          </div>

          <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-700 mb-1">
              Número de WhatsApp (con lada, ej. 529932227028)
            </label>
            <input
              v-model="settingsForm.whatsapp_number"
              type="text"
              required
              placeholder="529932227028"
              class="w-full rounded-lg border border-neutral-300 px-3.5 py-2 text-sm focus:outline-none focus:border-black"
            />
          </div>

          <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-700 mb-1">
              Instagram
            </label>
            <input
              v-model="settingsForm.instagram_handle"
              type="text"
              placeholder="@deodei_cosmetics"
              class="w-full rounded-lg border border-neutral-300 px-3.5 py-2 text-sm focus:outline-none focus:border-black"
            />
          </div>

          <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-700 mb-1">
              Facebook
            </label>
            <input
              v-model="settingsForm.facebook_name"
              type="text"
              placeholder="Deodei Cosmetics"
              class="w-full rounded-lg border border-neutral-300 px-3.5 py-2 text-sm focus:outline-none focus:border-black"
            />
          </div>

          <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-700 mb-1">
              Correo electrónico
            </label>
            <input
              v-model="settingsForm.email"
              type="email"
              placeholder="deodeicosmetics@gmail.com"
              class="w-full rounded-lg border border-neutral-300 px-3.5 py-2 text-sm focus:outline-none focus:border-black"
            />
          </div>

          <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-700 mb-1">
              Teléfono visible en pie de página
            </label>
            <input
              v-model="settingsForm.contact_phone"
              type="text"
              placeholder="55 7869 4945"
              class="w-full rounded-lg border border-neutral-300 px-3.5 py-2 text-sm focus:outline-none focus:border-black"
            />
          </div>

          <div class="md:col-span-2 flex justify-end pt-2">
            <button
              type="submit"
              :disabled="savingSettings"
              class="rounded-lg bg-[#669966] hover:bg-[#558555] disabled:opacity-60 text-white text-sm font-semibold px-5 py-2.5 transition cursor-pointer"
            >
              {{ savingSettings ? 'Guardando...' : 'Guardar configuración de WhatsApp' }}
            </button>
          </div>
        </form>
      </section>

      <!-- Sección 2: Gestión de productos -->
      <section class="bg-white rounded-2xl border border-neutral-200 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-neutral-100 pb-4">
          <div>
            <h2 class="text-xl font-bold text-black">2. Productos del Catálogo ({{ products.length }})</h2>
            <p class="text-sm text-neutral-500 mt-0.5">
              Agrega nuevos tratamientos, edita ingredientes, sube fotos o activa/oculta productos sin borrarlos.
            </p>
          </div>

          <button
            type="button"
            @click="openCreateProduct"
            class="rounded-lg bg-black hover:bg-neutral-800 text-white text-sm font-semibold px-4 py-2.5 transition cursor-pointer self-start sm:self-auto"
          >
            + Nuevo producto
          </button>
        </div>

        <!-- Formulario crear / editar producto -->
        <div
          v-if="showProductForm"
          class="mt-6 rounded-xl border border-neutral-300 bg-neutral-50 p-5"
        >
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-black">
              {{ editingProductId ? 'Editar producto' : 'Nuevo producto' }}
            </h3>
            <button
              type="button"
              @click="closeProductForm"
              class="text-xs font-semibold text-neutral-500 hover:text-black cursor-pointer"
            >
              Cancelar ×
            </button>
          </div>

          <form @submit.prevent="saveProduct" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-700 mb-1">
                Línea capilar *
              </label>
              <select
                v-model="productForm.line_id"
                required
                class="w-full rounded-lg border border-neutral-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:border-black"
              >
                <option value="" disabled>Selecciona una línea</option>
                <option v-for="line in lines" :key="line.id" :value="line.id">
                  {{ line.name }}
                </option>
              </select>
            </div>

            <div>
              <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-700 mb-1">
                Nombre del producto *
              </label>
              <input
                v-model="productForm.name"
                type="text"
                required
                placeholder="Ej. Champú Anticaída Fortalecedor"
                class="w-full rounded-lg border border-neutral-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:border-black"
              />
            </div>

            <div>
              <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-700 mb-1">
                Subtítulo corto
              </label>
              <input
                v-model="productForm.subtitle"
                type="text"
                placeholder="Ej. Estimula el crecimiento y fortalece el folículo"
                class="w-full rounded-lg border border-neutral-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:border-black"
              />
            </div>

            <div>
              <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-700 mb-1">
                Presentaciones
              </label>
              <input
                v-model="productForm.presentations"
                type="text"
                placeholder="Ej. 250 ml / 1000 ml"
                class="w-full rounded-lg border border-neutral-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:border-black"
              />
            </div>

            <!-- Imagen del producto -->
            <div class="md:col-span-2 rounded-xl border border-neutral-200 bg-white p-4">
              <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-700 mb-1">
                Fotografía del producto (JPG, PNG o WEBP — máx. 4 MB)
              </label>
              <input
                type="file"
                accept="image/jpeg,image/png,image/webp"
                @change="handleImageChange"
                class="block w-full text-xs text-neutral-600 file:mr-4 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-black file:text-white hover:file:bg-neutral-800 cursor-pointer"
              />

              <div v-if="previewImageUrl" class="mt-3 flex items-center gap-4">
                <img
                  :src="previewImageUrl"
                  alt="Vista previa del producto"
                  class="h-20 w-20 object-cover rounded-lg border border-neutral-200"
                />
                <div class="space-y-1">
                  <p class="text-xs font-medium text-neutral-700">
                    {{ selectedImageFile ? `Nueva foto seleccionada: ${selectedImageFile.name}` : 'Imagen actual del producto' }}
                  </p>
                  <button
                    type="button"
                    @click="clearImageSelection"
                    class="text-xs font-semibold text-red-700 hover:underline cursor-pointer"
                  >
                    Quitar imagen (usar ilustración de ejemplo)
                  </button>
                </div>
              </div>
              <p v-else class="mt-2 text-xs text-neutral-400">
                Si no subes foto, el catálogo mostrará automáticamente una ilustración de ejemplo según el color de la línea.
              </p>
            </div>

            <div class="md:col-span-2">
              <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-700 mb-1">
                Ideal para (tipo de cabello o problema)
              </label>
              <input
                v-model="productForm.hair_or_concern"
                type="text"
                placeholder="Ej. Cabello débil, fino o con caída excesiva"
                class="w-full rounded-lg border border-neutral-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:border-black"
              />
            </div>

            <div class="md:col-span-2">
              <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-700 mb-1">
                Activos e ingredientes botánicos
              </label>
              <textarea
                v-model="productForm.active_ingredients"
                rows="2"
                placeholder="Ej. Guásimo, cacao, romero, ortiga, cola de caballo y minoxidil orgánico"
                class="w-full rounded-lg border border-neutral-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:border-black"
              ></textarea>
            </div>

            <div class="md:col-span-2">
              <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-700 mb-1">
                Beneficios principales (uno por línea)
              </label>
              <textarea
                v-model="productForm.benefitsText"
                rows="3"
                placeholder="Detiene y previene la caída excesiva
Libre de sulfatos y parabenos"
                class="w-full rounded-lg border border-neutral-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:border-black"
              ></textarea>
            </div>

            <div class="flex items-center gap-6">
              <label class="inline-flex items-center gap-2 text-sm text-neutral-800 cursor-pointer">
                <input v-model="productForm.is_active" type="checkbox" class="rounded border-neutral-300" />
                <span>Visible en catálogo</span>
              </label>

              <label class="inline-flex items-center gap-2 text-sm text-neutral-800 cursor-pointer">
                <input v-model="productForm.is_featured" type="checkbox" class="rounded border-neutral-300" />
                <span>Destacado</span>
              </label>
            </div>

            <div class="flex justify-end gap-2">
              <button
                type="button"
                @click="closeProductForm"
                class="rounded-lg border border-neutral-300 bg-white text-neutral-800 text-sm font-semibold px-4 py-2 cursor-pointer"
              >
                Cancelar
              </button>
              <button
                type="submit"
                :disabled="savingProduct"
                class="rounded-lg bg-[#669966] hover:bg-[#558555] disabled:opacity-60 text-white text-sm font-semibold px-5 py-2 cursor-pointer"
              >
                {{ savingProduct ? 'Guardando...' : 'Guardar producto' }}
              </button>
            </div>
          </form>
        </div>

        <!-- Tabla de productos -->
        <div v-if="loading" class="py-12 text-center text-sm text-neutral-500">
          Cargando productos...
        </div>

        <div v-else class="mt-6 overflow-x-auto">
          <table class="w-full text-left border-collapse text-sm">
            <thead>
              <tr class="border-b border-neutral-200 text-xs uppercase tracking-wider text-neutral-500">
                <th class="py-3 pr-4">Producto</th>
                <th class="py-3 px-4">Foto</th>
                <th class="py-3 px-4">Línea</th>
                <th class="py-3 px-4">Presentaciones</th>
                <th class="py-3 px-4">Estado</th>
                <th class="py-3 pl-4 text-right">Acciones</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-neutral-100">
              <tr v-for="product in products" :key="product.id" class="hover:bg-neutral-50">
                <td class="py-3.5 pr-4">
                  <p class="font-semibold text-black">{{ product.name }}</p>
                  <p v-if="product.subtitle" class="text-xs text-neutral-500 line-clamp-1">
                    {{ product.subtitle }}
                  </p>
                </td>
                <td class="py-3.5 px-4">
                  <img
                    v-if="product.image_url"
                    :src="product.image_url"
                    :alt="product.name"
                    class="h-10 w-10 object-cover rounded-lg border border-neutral-200"
                  />
                  <span v-else class="text-[11px] text-neutral-400">Ejemplo</span>
                </td>
                <td class="py-3.5 px-4">
                  <span
                    class="inline-block text-[11px] font-bold px-2.5 py-0.5 rounded-full text-white"
                    :style="{ backgroundColor: product.line?.accent_color || '#669966' }"
                  >
                    {{ product.line?.name }}
                  </span>
                </td>
                <td class="py-3.5 px-4 text-neutral-600 text-xs">
                  {{ product.presentations || '—' }}
                </td>
                <td class="py-3.5 px-4">
                  <span
                    :class="[
                      'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold',
                      product.is_active
                        ? 'bg-[#669966]/15 text-[#244224]'
                        : 'bg-neutral-200 text-neutral-600'
                    ]"
                  >
                    {{ product.is_active ? 'Activo' : 'Oculto' }}
                  </span>
                </td>
                <td class="py-3.5 pl-4 text-right whitespace-nowrap space-x-2">
                  <button
                    type="button"
                    @click="openEditProduct(product)"
                    class="rounded-lg border border-neutral-300 hover:border-black px-3 py-1.5 text-xs font-semibold text-neutral-900 cursor-pointer"
                  >
                    Editar
                  </button>
                  <button
                    type="button"
                    @click="toggleProductStatus(product)"
                    class="rounded-lg border border-neutral-300 hover:border-black px-3 py-1.5 text-xs font-semibold text-neutral-700 cursor-pointer"
                  >
                    {{ product.is_active ? 'Ocultar' : 'Activar' }}
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue';

const loading = ref(true);
const savingSettings = ref(false);
const savingProduct = ref(false);
const showProductForm = ref(false);
const editingProductId = ref(null);

const lines = ref([]);
const products = ref([]);

const selectedImageFile = ref(null);
const localObjectPreviewUrl = ref(null);
const existingImageUrl = ref(null);
const removeImageFlag = ref(false);

const feedback = reactive({
  type: 'success',
  message: '',
});

const settingsForm = reactive({
  brand_name: 'DEODEI Beauty For Life',
  whatsapp_number: '',
  whatsapp_template: '',
  instagram_handle: '',
  facebook_name: '',
  email: '',
  contact_phone: '',
});

const productForm = reactive({
  line_id: '',
  name: '',
  subtitle: '',
  presentations: '',
  hair_or_concern: '',
  active_ingredients: '',
  benefitsText: '',
  is_active: true,
  is_featured: false,
  sort_order: 0,
});

const previewImageUrl = computed(() => {
  if (localObjectPreviewUrl.value) return localObjectPreviewUrl.value;
  if (!removeImageFlag.value && existingImageUrl.value) return existingImageUrl.value;
  return null;
});

function getCsrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function notify(message, type = 'success') {
  feedback.type = type;
  feedback.message = message;
}

function resetImageState() {
  if (localObjectPreviewUrl.value) {
    URL.revokeObjectURL(localObjectPreviewUrl.value);
    localObjectPreviewUrl.value = null;
  }
  selectedImageFile.value = null;
  existingImageUrl.value = null;
  removeImageFlag.value = false;
}

function handleImageChange(event) {
  const file = event.target.files?.[0] || null;
  if (localObjectPreviewUrl.value) {
    URL.revokeObjectURL(localObjectPreviewUrl.value);
    localObjectPreviewUrl.value = null;
  }
  selectedImageFile.value = file;
  removeImageFlag.value = false;
  if (file) {
    localObjectPreviewUrl.value = URL.createObjectURL(file);
  }
}

function clearImageSelection() {
  if (localObjectPreviewUrl.value) {
    URL.revokeObjectURL(localObjectPreviewUrl.value);
    localObjectPreviewUrl.value = null;
  }
  selectedImageFile.value = null;
  removeImageFlag.value = true;
}

async function loadData() {
  loading.value = true;
  try {
    const res = await fetch('/api/catalogo?include_inactive=1');
    const data = await res.json();
    lines.value = data.lines || [];
    products.value = data.products || [];

    if (data.settings) {
      Object.assign(settingsForm, {
        brand_name: data.settings.brand_name || 'DEODEI Beauty For Life',
        whatsapp_number: data.settings.whatsapp_number || '',
        whatsapp_template: data.settings.whatsapp_template || '',
        instagram_handle: data.settings.instagram_handle || '',
        facebook_name: data.settings.facebook_name || '',
        email: data.settings.email || '',
        contact_phone: data.settings.contact_phone || '',
      });
    }
  } catch (e) {
    notify('No se pudieron cargar los datos del catálogo.', 'error');
  } finally {
    loading.value = false;
  }
}

async function saveSettings() {
  savingSettings.value = true;
  try {
    const res = await fetch('/api/admin/settings', {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
      },
      body: JSON.stringify(settingsForm),
    });

    const data = await res.json();
    if (!res.ok) {
      notify(data.message || 'Error al guardar la configuración.', 'error');
      return;
    }

    notify(data.message || 'Configuración actualizada.');
  } catch (e) {
    notify('Error de red al guardar WhatsApp y contacto.', 'error');
  } finally {
    savingSettings.value = false;
  }
}

function openCreateProduct() {
  editingProductId.value = null;
  resetImageState();
  Object.assign(productForm, {
    line_id: lines.value[0]?.id || '',
    name: '',
    subtitle: '',
    presentations: '',
    hair_or_concern: '',
    active_ingredients: '',
    benefitsText: '',
    is_active: true,
    is_featured: false,
    sort_order: products.value.length + 1,
  });
  showProductForm.value = true;
}

function openEditProduct(product) {
  editingProductId.value = product.id;
  resetImageState();
  existingImageUrl.value = product.image_url || null;
  Object.assign(productForm, {
    line_id: product.line_id,
    name: product.name || '',
    subtitle: product.subtitle || '',
    presentations: product.presentations || '',
    hair_or_concern: product.hair_or_concern || '',
    active_ingredients: product.active_ingredients || '',
    benefitsText: Array.isArray(product.benefits) ? product.benefits.join('\n') : '',
    is_active: Boolean(product.is_active),
    is_featured: Boolean(product.is_featured),
    sort_order: product.sort_order ?? 0,
  });
  showProductForm.value = true;
}

function closeProductForm() {
  showProductForm.value = false;
  editingProductId.value = null;
  resetImageState();
}

async function saveProduct() {
  savingProduct.value = true;
  try {
    const isEditing = Boolean(editingProductId.value);
    const url = isEditing
      ? `/api/admin/products/${editingProductId.value}`
      : '/api/admin/products';

    const formData = new FormData();
    if (isEditing) {
      formData.append('_method', 'PUT');
    }
    formData.append('line_id', String(productForm.line_id));
    formData.append('name', productForm.name);
    formData.append('subtitle', productForm.subtitle || '');
    formData.append('presentations', productForm.presentations || '');
    formData.append('hair_or_concern', productForm.hair_or_concern || '');
    formData.append('active_ingredients', productForm.active_ingredients || '');
    formData.append('benefits', productForm.benefitsText || '');
    formData.append('is_active', productForm.is_active ? '1' : '0');
    formData.append('is_featured', productForm.is_featured ? '1' : '0');
    formData.append('sort_order', String(productForm.sort_order ?? 0));
    formData.append('remove_image', removeImageFlag.value ? '1' : '0');

    if (selectedImageFile.value) {
      formData.append('image', selectedImageFile.value);
    }

    const res = await fetch(url, {
      method: 'POST',
      headers: {
        Accept: 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
      },
      body: formData,
    });

    const data = await res.json();
    if (!res.ok) {
      notify(data.message || 'Revisa los datos o el formato de la imagen.', 'error');
      return;
    }

    notify(data.message || 'Producto guardado.');
    closeProductForm();
    await loadData();
  } catch (e) {
    notify('Error de red al guardar el producto.', 'error');
  } finally {
    savingProduct.value = false;
  }
}

async function toggleProductStatus(product) {
  try {
    const res = await fetch(`/api/admin/products/${product.id}/toggle`, {
      method: 'PATCH',
      headers: {
        Accept: 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
      },
    });
    const data = await res.json();
    if (!res.ok) {
      notify(data.message || 'No se pudo cambiar el estado.', 'error');
      return;
    }
    notify(data.message || 'Estado actualizado.');
    await loadData();
  } catch (e) {
    notify('Error de red al actualizar estado.', 'error');
  }
}

onMounted(() => {
  loadData();
});
</script>
