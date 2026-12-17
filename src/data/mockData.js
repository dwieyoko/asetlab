import { ref } from 'vue';
import { ProductsApi, OrdersApi, TransactionsApi } from '@/services/api';
import { isAdmin } from '@/stores/auth';

function slugifyLocal(text) {
  return String(text || '')
    .toLowerCase()
    .trim()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '');
}

function normalizeProduct(p) {
  return {
    ...p,
    slug: p.slug || slugifyLocal(p.title || p.id),
    price: Number(p.price || 0),
    original_price: p.original_price ? Number(p.original_price) : null,
    downloads: Number(p.downloads || 0),
    rating: Number(p.rating || 5.0),
    license_type: p.license_type || 'Commercial Single Project',
    highlights: Array.isArray(p.highlights) ? p.highlights : [],
    gallery_images: Array.isArray(p.gallery_images) ? p.gallery_images.filter(Boolean) : [],
    tags: Array.isArray(p.tags) ? p.tags : [],
    file_size: Number(p.file_size || 0),
    has_file: Boolean(p.has_file || p.file_path),
  };
}

// Bersihkan sisa cache dummy localStorage versi lama agar produksi selalu menampilkan data riil dari API
if (typeof window !== 'undefined') {
  try {
    localStorage.removeItem('asetlab_products');
    localStorage.removeItem('asetlab_orders');
  } catch {
    // ignore storage errors
  }
}

export const products = ref([]);
export const orders = ref([]);
export const transactions = ref([]);
export const productsLoaded = ref(false);
export const remoteSyncError = ref('');

// CRUD Operations: Produk Digital (API-first tanpa fallback data dummy)
export async function addProduct(newProduct) {
  const payload = normalizeProduct({
    id: newProduct.id || `PROD-${Date.now().toString().slice(-6)}`,
    slug: newProduct.slug || slugifyLocal(newProduct.title),
    sku: newProduct.sku || `SKU-${Date.now().toString().slice(-6)}`,
    title: newProduct.title,
    category: newProduct.category || 'UI Kit',
    price: Number(newProduct.price) || 0,
    original_price: newProduct.original_price ? Number(newProduct.original_price) : null,
    downloads: 0,
    rating: 5.0,
    status: newProduct.status || 'Live',
    version: newProduct.version || 'v1.0.0',
    license_type: newProduct.license_type || 'Commercial Single Project',
    description: newProduct.description || '',
    highlights: Array.isArray(newProduct.highlights) ? newProduct.highlights : [],
    preview_url: newProduct.preview_url || '',
    image: newProduct.image || '',
    gallery_images: Array.isArray(newProduct.gallery_images) ? newProduct.gallery_images : [],
    file_path: newProduct.file_path || null,
    file_name: newProduct.file_name || null,
    file_size: Number(newProduct.file_size || 0),
    tags: Array.isArray(newProduct.tags) && newProduct.tags.length > 0 ? newProduct.tags : [newProduct.category || 'UI Kit'],
  });

  const res = await ProductsApi.create(payload);
  const created = normalizeProduct(res?.data || payload);
  products.value.unshift(created);
  return { product: created, synced: true };
}

export async function updateProduct(id, updatedFields) {
  const index = products.value.findIndex((p) => p.id === id);
  if (index === -1) return null;

  const res = await ProductsApi.update(id, updatedFields);
  const updated = normalizeProduct(res?.data || { ...products.value[index], ...updatedFields });
  products.value[index] = updated;
  return { product: updated, synced: true };
}

export async function deleteProduct(id) {
  const index = products.value.findIndex((p) => p.id === id);
  if (index === -1) return null;

  await ProductsApi.delete(id);
  const deleted = products.value.splice(index, 1)[0];
  return { product: deleted, synced: true };
}

// CRUD Operations: Projek / Pesanan (API-first)
export async function addOrder(newOrder) {
  const payload = {
    client: newOrder.client,
    clientEmail: newOrder.clientEmail || '',
    clientAvatar: newOrder.clientAvatar || '',
    project: newOrder.project,
    scope: newOrder.scope || 'Custom Web Development',
    assignee: newOrder.assignee || 'Tim AsetLab',
    budget: Number(newOrder.budget) || 0,
    deadline: newOrder.deadline || new Date().toISOString().slice(0, 10),
    progress: Number(newOrder.progress) || 10,
    status: newOrder.status || 'Menunggu Konfirmasi',
  };
  const res = await OrdersApi.create(payload);
  const created = res?.data || payload;
  orders.value.unshift(created);
  return created;
}

export async function updateOrder(id, updatedFields) {
  const index = orders.value.findIndex((o) => o.id === id);
  if (index === -1) return null;

  await OrdersApi.update(id, updatedFields);
  orders.value[index] = { ...orders.value[index], ...updatedFields };
  return orders.value[index];
}

export async function deleteOrder(id) {
  const index = orders.value.findIndex((o) => o.id === id);
  if (index === -1) return null;

  await OrdersApi.delete(id);
  return orders.value.splice(index, 1)[0];
}

/**
 * Sinkronisasi data riil dari database API
 */
export async function syncWithRemoteDatabase() {
  remoteSyncError.value = '';
  try {
    const params = isAdmin.value ? { scope: 'admin' } : {};
    const resProducts = await ProductsApi.getAll(params);
    if (resProducts && Array.isArray(resProducts.data)) {
      products.value = resProducts.data.map(normalizeProduct);
    } else {
      products.value = [];
    }
  } catch (e) {
    remoteSyncError.value = e?.message || 'Gagal memuat katalog produk dari server.';
    products.value = [];
  } finally {
    productsLoaded.value = true;
  }

  if (isAdmin.value) {
    try {
      const resOrders = await OrdersApi.getAll();
      orders.value = resOrders && Array.isArray(resOrders.data) ? resOrders.data : [];
    } catch {
      orders.value = [];
    }

    try {
      const resTrx = await TransactionsApi.getAll();
      transactions.value = resTrx && Array.isArray(resTrx.data) ? resTrx.data : [];
    } catch {
      transactions.value = [];
    }
  }
}

if (typeof window !== 'undefined') {
  syncWithRemoteDatabase();
}

export function formatRupiah(number) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(Number(number || 0));
}

export function formatFileSize(bytes) {
  const b = Number(bytes || 0);
  if (b <= 0) return '0 B';
  const units = ['B', 'KB', 'MB', 'GB'];
  const i = Math.min(units.length - 1, Math.floor(Math.log(b) / Math.log(1024)));
  return `${(b / Math.pow(1024, i)).toFixed(i === 0 ? 0 : 1)} ${units[i]}`;
}

export function deleteTransaction(id) {
  transactions.value = transactions.value.filter((t) => t.id !== id);
}

export function clearDummyTransactions() {
  const dummyIds = ['TRX-94821', 'TRX-94820', 'TRX-94819', 'TRX-94818', 'TRX-94817'];
  transactions.value = transactions.value.filter(
    (t) => !dummyIds.includes(t.id) && !String(t.id).startsWith('TRX-948')
  );
}
