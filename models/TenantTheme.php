<?php
// models/TenantTheme.php — MASTER DB
namespace Models;

class TenantTheme extends Model {
    protected string $table = 'tenant_themes';

    public function getByTenant(int $tenantId): array|false {
        return $this->where('tenant_id', $tenantId);
    }

    public function saveForTenant(int $tenantId, array $data): bool {
        $existing = $this->getByTenant($tenantId);
        if ($existing) return $this->update($existing['id'], $data);
        $data['tenant_id'] = $tenantId;
        return (bool)$this->create($data);
    }

    public function generateCssVariables(int $tenantId): string {
        $theme = $this->getByTenant($tenantId) ?: $this->defaults();
        $vars  = [
            '--color-primary'            => $theme['primary_color'],
            '--color-secondary'          => $theme['secondary_color'],
            '--color-accent'             => $theme['accent_color'],
            '--color-bg'                 => $theme['background_color'],
            '--color-surface'            => $theme['surface_color'],
            '--color-text'               => $theme['text_color'],
            '--color-text-muted'         => $theme['text_muted_color'],
            '--color-border'             => $theme['border_color'],
            '--color-navbar-bg'          => $theme['navbar_bg'],
            '--color-navbar-text'        => $theme['navbar_text'],
            '--color-footer-bg'          => $theme['footer_bg'],
            '--color-footer-text'        => $theme['footer_text'],
            '--color-btn-primary'        => $theme['btn_primary_bg'],
            '--color-btn-primary-text'   => $theme['btn_primary_text'],
            '--color-btn-secondary'      => $theme['btn_secondary_bg'],
            '--color-btn-secondary-text' => $theme['btn_secondary_text'],
            '--font-heading'             => "'{$theme['font_heading']}', serif",
            '--font-body'                => "'{$theme['font_body']}', sans-serif",
            '--font-size-base'           => $theme['font_size_base'],
            '--border-radius'            => $theme['border_radius'],
        ];
        $css = ":root {\n";
        foreach ($vars as $p => $v) $css .= "    $p: $v;\n";
        $css .= "}\n";
        if (!empty($theme['custom_css'])) {
            $css .= "\n/* Custom CSS */\n" . $theme['custom_css'] . "\n";
        }
        return $css;
    }

    public function defaults(): array {
        return [
            'primary_color'      => '#212529',
            'secondary_color'    => '#6c757d',
            'accent_color'       => '#dc3545',
            'background_color'   => '#ffffff',
            'surface_color'      => '#f8f9fa',
            'text_color'         => '#212529',
            'text_muted_color'   => '#6c757d',
            'border_color'       => '#dee2e6',
            'navbar_bg'          => '#ffffff',
            'navbar_text'        => '#212529',
            'footer_bg'          => '#212529',
            'footer_text'        => '#ffffff',
            'btn_primary_bg'     => '#212529',
            'btn_primary_text'   => '#ffffff',
            'btn_secondary_bg'   => '#6c757d',
            'btn_secondary_text' => '#ffffff',
            'font_heading'       => 'Playfair Display',
            'font_body'          => 'Inter',
            'font_size_base'     => '16px',
            'border_radius'      => '4px',
            'navbar_style'       => 'light',
            'layout_width'       => 'fluid',
            'custom_css'         => '',
        ];
    }
}