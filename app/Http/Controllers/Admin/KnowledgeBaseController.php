<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conclusion;
use App\Models\Fact;
use App\Models\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule as ValidationRule;
use Illuminate\View\View;

class KnowledgeBaseController extends Controller
{
    public function facts(): View
    {
        return view('admin.knowledge-base.facts', [
            'fakta' => Fact::orderByRaw('CAST(SUBSTRING(kode_fakta, 2) AS UNSIGNED)')->get(),
            'hasilAkhir' => Conclusion::orderByRaw('CAST(SUBSTRING(kode_kesimpulan, 2) AS UNSIGNED)')->get(),
        ]);
    }

    public function conclusions(): View
    {
        return view('admin.knowledge-base.conclusions', [
            'hasilAkhir' => Conclusion::orderByRaw('CAST(SUBSTRING(kode_kesimpulan, 2) AS UNSIGNED)')->get(),
        ]);
    }

    public function rules(): View
    {
        return view('admin.knowledge-base.rules', [
            'rules' => Rule::with('conclusion')
                ->orderByRaw('CAST(SUBSTRING(kode_rule, 2) AS UNSIGNED)')
                ->get(),
        ]);
    }

    public function createRule(): View
    {
        return view('admin.knowledge-base.rule-form', [
            'rule' => null,
            'fakta' => Fact::orderByRaw('CAST(SUBSTRING(kode_fakta, 2) AS UNSIGNED)')->get(),
            'hasilAkhir' => Conclusion::orderByRaw('CAST(SUBSTRING(kode_kesimpulan, 2) AS UNSIGNED)')->get(),
        ]);
    }

    public function storeRule(Request $request): RedirectResponse
    {
        $data = $this->validasiRule($request);

        $rule = Rule::create([
            'kode_rule' => $data['kode_rule'],
            'kondisi' => $data['kondisi'],
            'kesimpulan_kode' => $data['kesimpulan_kode'],
            'aktif' => $request->boolean('aktif', true),
        ]);
        $this->simpanKondisi($rule, $data['kode_fakta'] ?? []);

        return redirect()->route('admin.knowledge-base.rules')
            ->with('sukses', 'Rule berhasil ditambahkan.');
    }

    public function editRule(Rule $rule): View
    {
        $rule->load('conditions');

        return view('admin.knowledge-base.rule-form', [
            'rule' => $rule,
            'fakta' => Fact::orderByRaw('CAST(SUBSTRING(kode_fakta, 2) AS UNSIGNED)')->get(),
            'hasilAkhir' => Conclusion::orderByRaw('CAST(SUBSTRING(kode_kesimpulan, 2) AS UNSIGNED)')->get(),
        ]);
    }

    public function updateRule(Request $request, Rule $rule): RedirectResponse
    {
        $data = $this->validasiRule($request, $rule);

        $rule->update([
            'kode_rule' => $data['kode_rule'],
            'kondisi' => $data['kondisi'],
            'kesimpulan_kode' => $data['kesimpulan_kode'],
            'aktif' => $request->boolean('aktif'),
        ]);
        $this->simpanKondisi($rule, $data['kode_fakta'] ?? []);

        return redirect()->route('admin.knowledge-base.rules')
            ->with('sukses', 'Rule berhasil diubah.');
    }

    public function destroyRule(Rule $rule): RedirectResponse
    {
        $rule->conditions()->delete();
        $rule->delete();

        return redirect()->route('admin.knowledge-base.rules')
            ->with('sukses', 'Rule berhasil dihapus.');
    }

    private function validasiRule(Request $request, ?Rule $rule = null): array
    {
        return $request->validate([
            'kode_rule' => ['required', 'string', 'max:10',
                ValidationRule::unique('rules', 'kode_rule')->ignore($rule?->id)],
            'kondisi' => ['required', 'string'],
            'kesimpulan_kode' => ['required', 'exists:conclusions,kode_kesimpulan'],
            'kode_fakta' => ['nullable', 'array'],
            'kode_fakta.*' => ['exists:facts,kode_fakta'],
        ]);
    }

    private function simpanKondisi(Rule $rule, array $kodeFakta): void
    {
        $rule->conditions()->delete();
        foreach ($kodeFakta as $kode) {
            $rule->conditions()->create(['kode_fakta' => $kode]);
        }
    }
}
