<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EventCatering;
use App\Models\CorporateCatering;
use App\Models\Contactus;
use App\Models\Registration;
use App\Models\Newsletter;
use App\Models\Address;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Support\Facades\Storage;
class DashboardController extends Controller
{
    public function eventCateringData()
    {
        $event = EventCatering::all();
        // dd($event); // uncomment to test
        // dd(EventCatering::count());


        return view(
            'Admin.Dashboard.Catering.event-catering',
            compact('event')
        );
    }


    public function corporateCateringData()
    {
        $corporate=CorporateCatering::all();
        return view('Admin.Dashboard.Catering.corporate-catering',compact('corporate'));

    }

       public function contactUsData()
      {
        $contact=Contactus::all();
        return view('Admin.Dashboard.contactus',compact('contact'));
      }

         public function userData()
      {
        $user=Registration::all();
        return view('Admin.Dashboard.users',compact('user'));
      }

      public function emailsandnewslettersData()
      {
        $email_newsletters=Newsletter::all();
        return view('Admin.Dashboard.emails-newsletter',compact('email_newsletters'));
      }

      public function shippingAddressData()
      {
        $address=Address::all();
        return view('Admin.Dashboard.shipping-address',compact('address'));
      }
     

      //Food Menu Files
   public function categoriesIndex()
    {
        $categories = MenuCategory::withCount('items')->orderBy('display_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function categoriesCreate()
    {
        return view('admin.categories.create');
    }

    public function categoriesStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:3072',
            'display_order' => 'required|integer',
            // 'is_active' => 'boolean'
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menu-categories', 'public');
            $validated['image'] = $imagePath;
        }

        // $validated['is_active'] = $request->has('is_active');
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        MenuCategory::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully!');
    }

    public function categoriesEdit($id)
    {
        $category = MenuCategory::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function categoriesUpdate(Request $request, $id)
    {
        $category = MenuCategory::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:3072',
            'display_order' => 'required|integer',
            'is_active' => 'boolean'
        ],[
            'name.required' => 'Category name is required.',
            'name.string' => 'Category name must contain only valid characters.',
           'name.max' => 'Category name cannot exceed 255 characters.',
            // Image
           'image.image' => 'Uploaded file must be an image.',
           'image.mimes' => 'Image must be in JPEG, PNG, JPG format.',
           'image.max' => 'Maximum allowed image size is 3MB.',
           // Display Order
           'display_order.required' => 'Display order is required.',
           'display_order.integer' => 'Display order must be a valid number.',

    // Status
    'is_active.boolean' => 'Invalid status selected.'
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $imagePath = $request->file('image')->store('menu-categories', 'public');
            $validated['image'] = $imagePath;
        }

        $validated['is_active'] = $request->has('is_active');

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully!');
    }

    public function categoriesDestroy($id)
    {
        $category = MenuCategory::findOrFail($id);
        
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }
        
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully!');
    }

    // Items Management
    public function itemsIndex(Request $request)
    {
        $categoryId = $request->get('category_id');
        $category = MenuCategory::findOrFail($categoryId);
        $items = MenuItem::where('category_id', $categoryId)
                        ->orderBy('display_order')
                        ->get();

        return view('admin.items.index', compact('items', 'category'));
    }

    // public function itemsStore(Request $request)
    // {
       
    //     $validated = $request->validate([
    //         'category_id' => 'required|exists:menu_categories,id',
    //         'name' => 'required|string|max:255',
    //         'display_order' => 'required|integer|min:1',
    //         'is_active' => 'boolean'
    //     ]);

    //     $validated['is_active'] = $request->has('is_active');

    //     MenuItem::create($validated);

    //     return redirect()->route('admin.items.index', ['category_id' => $request->category_id])
    //         ->with('success', 'Item added successfully!');
    // }


    public function itemsStore(Request $request)
{
    $validated = $request->validate([
        'category_id' => 'required|exists:menu_categories,id',
        'name' => 'required|string|max:255',
        'display_order' => 'required|integer|min:1',
    ]);

    $validated['is_active'] = $request->has('is_active') ? 1 : 0;

    MenuItem::create($validated);

    return redirect()->route('admin.items.index', ['category_id' => $request->category_id])
        ->with('success', 'Item added successfully!');
}

    public function itemsEdit($id)
    {
        $item = MenuItem::with('category')->findOrFail($id);
        return view('admin.items.edit', compact('item'));
    }

    public function itemsUpdate(Request $request, $id)
    {
        $item = MenuItem::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'display_order' => 'required|integer',
            'is_active' => 'boolean'
        ]);

        $validated['is_active'] = $request->has('is_active');

        $item->update($validated);

        return redirect()->route('admin.items.index', ['category_id' => $item->category_id])
            ->with('success', 'Item updated successfully!');
    }

    public function itemsDestroy($id)
    {
        $item = MenuItem::findOrFail($id);
        $categoryId = $item->category_id;
        $item->delete();

        return redirect()->route('admin.items.index', ['category_id' => $categoryId])
            ->with('success', 'Item deleted successfully!');
    }


}
