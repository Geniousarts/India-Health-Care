<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ImagePresets;
use App\Models\SiteSetting;
use App\Models\SmtpSetting;
use App\Traits\CommonTrait;
use App\Traits\ImageGenTrait;
use Illuminate\Http\Request;


class SettingController extends Controller
{
    use CommonTrait, ImageGenTrait;

    public $path = 'upload/template/thumbnail/';
    public $image_preset;
    public $image_preset_main;

    public function __construct()
    {
        $this->image_preset = ImagePresets::whereIn('id', [1])->get();
        $this->image_preset_main = ImagePresets::find(14);
    }

    public function SmtpSetting()
    {
        $setting = SmtpSetting::find(1);
        return view('backend.setting.smpt_update', compact('setting'));
    }

    public function UpdateSmtpSetting(Request $request, $id)
    {
        $request->validate([
            'mailer' => 'required|string',
            'host' => 'required|string',
            'port' => 'required|numeric',
            'username' => 'required|string',
            'password' => 'nullable|string',
            'encryption' => 'nullable|string',
            'from_name' => 'required|string',
            'from_address' => 'required|email',
        ]);

        return $this->executeWithNotification(
            function () use ($request, $id) {
                SmtpSetting::findOrFail($id)->update([
                    'mailer'       => $request->mailer,
                    'host'         => $request->host,
                    'port'         => $request->port,
                    'username'     => $request->username,
                    'password'     => $request->password,
                    'encryption'   => $request->encryption,
                    'from_name'    => $request->from_name,
                    'from_address' => $request->from_address,
                ]);
            },
            'SMTP Setting Updated Successfully',
            'Failed to update SMTP setting.'
        );
    }

    public function SiteSetting()
    {
        $sitesetting = SiteSetting::find(1);
        return view('backend.setting.site_update', compact('sitesetting'));
    }

    public function UpdateSiteSetting(Request $request, $id)
    {
        $request->validate([
            'site_title' => 'required|string',
            'app_name' => 'required|string',
            'logo' => 'nullable|mimes:jpeg,jpg,png|max:2048',
            'favicon' => 'nullable|mimes:jpeg,jpg,png|max:1048',
            'map' => 'nullable|mimes:jpeg,jpg,png|max:2048',
        ]);

        return $this->executeWithNotification(
            function () use ($request, $id) {
                $siteSetting = SiteSetting::findOrFail($id);

                $logo_url = $this->processImageUpload($request, 'logo', $siteSetting->logo);
                $favicon_url = $this->processImageUpload($request, 'favicon', $siteSetting->favicon);
                $map_url = $this->processImageUpload($request, 'map', $siteSetting->map);

                $siteSetting->update([
                    'site_title'        => $request->site_title,
                    'meta_description'  => $request->meta_description,
                    'meta_keywords'     => $request->meta_keywords,
                    'about'             => $request->about,
                    'support_phone'     => $request->support_phone,
                    'company_address'   => $request->company_address,
                    'app_name'          => $request->app_name,
                    'email'             => $request->email,
                    'facebook'          => $request->facebook,
                    'twitter'           => $request->twitter,
                    'gplus'             => $request->gplus,
                    'linkdin'           => $request->linkdin,
                    'copywrite'         => $request->copywrite,
                    'paginate'          => $request->paginate,
                    'map'               => $map_url,
                    'logo'              => $logo_url,
                    'favicon'           => $favicon_url,
                ]);
            },
            'Site Setting Updated Successfully',
            'Failed to update site setting.'
        );
    }

    /**
     * Helper to handle image uploads with preservation of existing images.
     *
     * @param Request $request
     * @param string $field
     * @param string|null $existingPath
     * @return string|null
     */
    protected function processImageUpload(Request $request, string $field, ?string $existingPath)
    {
        if ($request->hasFile($field)) {
            return $this->imageGenrator(
                $request->file($field),
                $this->image_preset_main,
                $this->image_preset,
                $this->path
            );
        }
        return $existingPath;
    }


}
