<?php

namespace App\Http\Controllers;

use App\Models\Line;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        return view('catalogo');
    }

    public function admin(): View
    {
        return view('admin');
    }

    public function data(Request $request): JsonResponse
    {
        $lineSlug = $request->query('line');
        $search = trim((string) $request->query('q', ''));
        $featuredOnly = filter_var($request->query('featured', false), FILTER_VALIDATE_BOOLEAN);
        $includeInactive = filter_var($request->query('include_inactive', false), FILTER_VALIDATE_BOOLEAN);

        $linesQuery = Line::query()->orderBy('sort_order');
        if (! $includeInactive) {
            $linesQuery->where('is_active', true);
        }

        $lines = $linesQuery
            ->withCount(['products' => function ($query) use ($includeInactive) {
                if (! $includeInactive) {
                    $query->where('is_active', true);
                }
            }])
            ->get();

        $productsQuery = Product::query()->with('line');

        if (! $includeInactive) {
            $productsQuery->where('is_active', true)
                ->whereHas('line', function ($query) {
                    $query->where('is_active', true);
                });
        }

        if ($lineSlug && $lineSlug !== 'all') {
            $productsQuery->whereHas('line', function ($query) use ($lineSlug) {
                $query->where('slug', $lineSlug);
            });
        }

        if ($featuredOnly) {
            $productsQuery->where('is_featured', true);
        }

        if ($search !== '') {
            $productsQuery->where(function ($query) use ($search) {
                $like = '%' . $search . '%';
                $query->where('name', 'like', $like)
                    ->orWhere('subtitle', 'like', $like)
                    ->orWhere('active_ingredients', 'like', $like)
                    ->orWhere('hair_or_concern', 'like', $like);
            });
        }

        $products = $productsQuery
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function (Product $product) {
                $product->image_url = $this->resolveImageUrl($product->image_path);
                return $product;
            });

        $settings = SiteSetting::query()->first();

        return response()->json([
            'settings' => $settings,
            'lines' => $lines,
            'products' => $products,
        ]);
    }

    public function updateSettings(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:120'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'whatsapp_template' => ['nullable', 'string', 'max:600'],
            'instagram_handle' => ['nullable', 'string', 'max:100'],
            'facebook_name' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
        ]);

        $validated['whatsapp_number'] = preg_replace('/\D/', '', $validated['whatsapp_number']);

        $settings = SiteSetting::query()->first();
        if (! $settings) {
            $settings = SiteSetting::create($validated);
        } else {
            $settings->update($validated);
        }

        return response()->json([
            'message' => 'Configuración de WhatsApp y contacto guardada.',
            'settings' => $settings->fresh(),
        ]);
    }

    public function storeProduct(Request $request): JsonResponse
    {
        $validated = $this->validateProduct($request);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug ?: 'producto-' . time();
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product = Product::create([
            'line_id' => $validated['line_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'subtitle' => $validated['subtitle'] ?? null,
            'benefits' => $validated['benefits'],
            'active_ingredients' => $validated['active_ingredients'] ?? null,
            'hair_or_concern' => $validated['hair_or_concern'] ?? null,
            'presentations' => $validated['presentations'] ?? null,
            'image_path' => $imagePath,
            'is_featured' => $validated['is_featured'],
            'is_active' => $validated['is_active'],
            'sort_order' => $validated['sort_order'],
        ]);

        $product->load('line');
        $product->image_url = $this->resolveImageUrl($product->image_path);

        return response()->json([
            'message' => 'Producto creado correctamente.',
            'product' => $product,
        ], 201);
    }

    public function updateProduct(Request $request, Product $product): JsonResponse
    {
        $validated = $this->validateProduct($request);

        $imagePath = $product->image_path;
        $removeImage = filter_var($request->input('remove_image', false), FILTER_VALIDATE_BOOLEAN);

        if ($request->hasFile('image')) {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        } elseif ($removeImage) {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = null;
        }

        $product->update([
            'line_id' => $validated['line_id'],
            'name' => $validated['name'],
            'subtitle' => $validated['subtitle'] ?? null,
            'benefits' => $validated['benefits'],
            'active_ingredients' => $validated['active_ingredients'] ?? null,
            'hair_or_concern' => $validated['hair_or_concern'] ?? null,
            'presentations' => $validated['presentations'] ?? null,
            'image_path' => $imagePath,
            'is_featured' => $validated['is_featured'],
            'is_active' => $validated['is_active'],
            'sort_order' => $validated['sort_order'],
        ]);

        $product->load('line');
        $product->image_url = $this->resolveImageUrl($product->image_path);

        return response()->json([
            'message' => 'Producto actualizado correctamente.',
            'product' => $product,
        ]);
    }

    public function toggleProduct(Product $product): JsonResponse
    {
        $product->update([
            'is_active' => ! $product->is_active,
        ]);

        $product->load('line');
        $product->image_url = $this->resolveImageUrl($product->image_path);

        return response()->json([
            'message' => $product->is_active ? 'Producto activado en el catálogo.' : 'Producto ocultado del catálogo.',
            'product' => $product,
        ]);
    }

    private function resolveImageUrl(?string $imagePath): ?string
    {
        if (! $imagePath) {
            return null;
        }

        if (Str::startsWith($imagePath, ['http://', 'https://'])) {
            return $imagePath;
        }

        $normalized = ltrim($imagePath, '/');
        if (Str::startsWith($normalized, 'storage/')) {
            return '/' . $normalized;
        }

        return '/storage/' . $normalized;
    }

    private function validateProduct(Request $request): array
    {
        $rawBenefits = $request->input('benefits', []);
        if (is_string($rawBenefits)) {
            $benefitsList = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $rawBenefits))));
        } elseif (is_array($rawBenefits)) {
            $benefitsList = array_values(array_filter(array_map('trim', $rawBenefits)));
        } else {
            $benefitsList = [];
        }

        $request->merge([
            'benefits' => $benefitsList,
            'is_featured' => filter_var($request->input('is_featured', false), FILTER_VALIDATE_BOOLEAN),
            'is_active' => filter_var($request->input('is_active', true), FILTER_VALIDATE_BOOLEAN),
            'sort_order' => (int) ($request->input('sort_order', 0)),
        ]);

        return $request->validate([
            'line_id' => ['required', 'exists:lines,id'],
            'name' => ['required', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'benefits' => ['nullable', 'array'],
            'benefits.*' => ['string', 'max:255'],
            'active_ingredients' => ['nullable', 'string', 'max:1000'],
            'hair_or_concern' => ['nullable', 'string', 'max:255'],
            'presentations' => ['nullable', 'string', 'max:120'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:9999'],
        ]);
    }
}
