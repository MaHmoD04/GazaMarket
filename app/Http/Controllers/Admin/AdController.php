<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Setting;
use App\Support\AccountRules;
use App\Support\PublicImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdController extends Controller
{
    public function index()
    {
        return view('admin.ads', ['ads' => Ad::latest('id')->get(), 'phone' => Setting::adsPhone()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:100'],
            'placement' => $this->placementRule(),
            // رابط http أو رقم هاتف فقط، حتى لا يُحقن رابط javascript
            'link' => ['nullable', 'string', 'max:500', 'regex:#^(https?://\S+|\+?\d{7,15})$#i'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
        ]);

        Ad::create([
            'user_id' => Auth::id(),
            'title' => $data['title'],
            'placement' => $data['placement'],
            'link' => $data['link'] ?? null,
            'image_path' => PublicImage::store($request->file('image'), 'ads'),
        ]);

        return back()->with('success', 'تم نشر الإعلان في: '.Ad::PLACEMENTS[$data['placement']]);
    }

    public function update(Request $request, Ad $ad)
    {
        $data = $request->validate(['placement' => $this->placementRule(), 'is_active' => ['required', 'boolean']]);
        $ad->update($data);

        return back()->with('success', 'تم تحديث الإعلان.');
    }

    public function destroy(Ad $ad)
    {
        $ad->delete();
        PublicImage::delete($ad->image_path);

        return back()->with('success', 'تم حذف الإعلان.');
    }

    public function updatePhone(Request $request)
    {
        $data = $request->validate(['ads_phone' => ['required', AccountRules::PHONE]]);
        Setting::updateOrCreate(['key' => 'ads_phone'], ['value' => $data['ads_phone']]);

        return back()->with('success', 'تم حفظ رقم التواصل للإعلانات.');
    }

    private function placementRule(): array
    {
        return ['required', Rule::in(array_keys(Ad::PLACEMENTS))];
    }
}
