<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Setting;
use App\View\Composers\FrontLayoutComposer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class SettingController extends Controller
{
    public function setting()
    {
        $data = Setting::first();
        if ($data === null) {
            $data = new Setting;
            $data->title = 'Company Name';
            $data->company = 'Company Name';
            $data->save();
            $data = Setting::first();
        }

        $about = About::first();
        if ($about === null) {
            $about = new About;
            $about->title = 'About';
            $about->save();
            $about = About::first();
        }

        return view('admin.settings', [
            'data' => $data,
            'about' => $about,
        ]);
    }

    public function saveSetting(Request $request)
    {
        $data = Setting::firstOrFail();

        DB::transaction(function () use ($request, $data) {
            $data->company = $request->input('company');
            $data->address = $request->input('address');
            $data->phone = $request->input('phone');
            $data->email = $request->input('email');
            $data->keywords = $request->input('keywords');
            $data->facebook = $request->input('facebook');
            $data->instagram = $request->input('instagram');
            $data->twitter = $request->input('twitter');
            $data->youtube = $request->input('youtube');

            $data->url_booking = $request->input('url_booking');
            $data->url_tripadvisor = $request->input('url_tripadvisor');
            $data->url_google_business = $request->input('url_google_business');
            $data->url_expedia = $request->input('url_expedia');
            $data->google_map_embed = $request->input('google_map_embed');

            $rate = (float) $request->input('usd_to_rwf_rate', $data->usd_to_rwf_rate ?? 1300);
            $data->usd_to_rwf_rate = $rate > 0 ? $rate : 1300;
            $data->facilities_intro = $request->input('facilities_intro');

            if ($request->hasFile('logo') && request('logo') != '') {
                $fileName = $this->storeOptimizedImage($request->file('logo'), 'public/images', 'logo');
                if ($fileName) {
                    $data->logo = $fileName;
                }
            }

            // Flexible Stay section
            $data->flexible_stay_heading = $request->input('flexible_stay_heading');
            $data->flexible_stay_subheading = $request->input('flexible_stay_subheading');

            $data->flexible_stay_card1_title = $request->input('flexible_stay_card1_title');
            $data->flexible_stay_card1_text = $request->input('flexible_stay_card1_text');
            $data->flexible_stay_card1_icon = $request->input('flexible_stay_card1_icon');

            $data->flexible_stay_card2_title = $request->input('flexible_stay_card2_title');
            $data->flexible_stay_card2_text = $request->input('flexible_stay_card2_text');
            $data->flexible_stay_card2_icon = $request->input('flexible_stay_card2_icon');

            $data->flexible_stay_card3_title = $request->input('flexible_stay_card3_title');
            $data->flexible_stay_card3_text = $request->input('flexible_stay_card3_text');
            $data->flexible_stay_card3_icon = $request->input('flexible_stay_card3_icon');

            if ($request->hasFile('flexible_stay_bg_image') && request('flexible_stay_bg_image') != '') {
                $fileName = $this->storeOptimizedImage($request->file('flexible_stay_bg_image'), 'public/images/pages', 'page');
                if ($fileName) {
                    $data->flexible_stay_bg_image = $fileName;
                }
            }

            // Payment methods section (Terms and About pages)
            $data->payment_heading = $request->input('payment_heading');
            $data->payment_intro = $request->input('payment_intro');
            $data->payment_support_text = $request->input('payment_support_text');
            $data->payment_methods = $this->cleanRows($request->input('payment_methods', []), ['icon', 'label', 'value'], ['label', 'value']);
            $data->payment_policies = $this->cleanRows($request->input('payment_policies', []), ['icon', 'title', 'text'], ['title', 'text']);

            $data->save();

            $about = About::first();
            if ($about === null) {
                $about = new About;
                $about->title = $data->company ?? 'About';
            }
            $about->welcome = $request->input('welcome');
            $about->terms = $request->input('terms');
            $about->background = $request->input('background');
            $about->save();
        });

        Cache::forget(FrontLayoutComposer::CACHE_KEY_SETTING);
        Cache::forget(FrontLayoutComposer::CACHE_KEY_ABOUT);

        return redirect()->back()->with('success', 'Settings have been updated successfully.');
    }

    /**
     * Keep only the given keys of each submitted row, trimmed, and drop rows
     * whose content fields are all empty. Unknown icons fall back to the first allowed one.
     */
    private function cleanRows($rows, array $keys, array $contentKeys): array
    {
        $clean = [];
        foreach (is_array($rows) ? $rows : [] as $row) {
            if (! is_array($row)) {
                continue;
            }
            $item = [];
            foreach ($keys as $key) {
                $item[$key] = trim((string) ($row[$key] ?? ''));
            }
            $hasContent = collect($contentKeys)->contains(fn ($key) => $item[$key] !== '');
            if (! $hasContent) {
                continue;
            }
            if (isset($item['icon']) && ! array_key_exists($item['icon'], Setting::PAYMENT_ICONS)) {
                $item['icon'] = array_key_first(Setting::PAYMENT_ICONS);
            }
            $clean[] = $item;
        }

        return $clean;
    }

    public function about()
    {
        $data = About::first();
        if ($data === null) {
            $data = new About;
            $data->title = 'Company Name';
            $data->save();
            $data = About::first();
        }

        return view('admin.about', ['data' => $data]);
    }

    public function saveAbout(Request $request)
    {
        $data = About::first();
        $data->terms = $request->input('terms');
        $data->welcome = $request->input('welcome');
        $data->background = $request->input('background');

        if ($request->hasFile('aboutImage') && request('aboutImage') != '') {
            $fileName = $this->storeOptimizedImage($request->file('aboutImage'), 'public/images/gallery', 'gallery');
            if ($fileName) {
                $data->aboutImage = $fileName;
            }
        }

        if ($request->hasFile('middleImage') && request('middleImage') != '') {
            $fileName = $this->storeOptimizedImage($request->file('middleImage'), 'public/images/gallery', 'gallery');
            if ($fileName) {
                $data->middleImage = $fileName;
            }
        }

        if ($request->hasFile('chooseusImage') && request('chooseusImage') != '') {
            $fileName = $this->storeOptimizedImage($request->file('chooseusImage'), 'public/images/gallery', 'gallery');
            if ($fileName) {
                $data->chooseusImage = $fileName;
            }
        }

        $data->update();

        Cache::forget(FrontLayoutComposer::CACHE_KEY_ABOUT);

        return redirect()->back()->with('success', 'Page has been updated successfully');
    }
}
