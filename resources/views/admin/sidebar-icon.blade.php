@php($icon = $websiteSetting?->admin_menu_icons[$menuKey] ?? $menuItem['icon'])
<span class="nav-symbol" aria-hidden="true">{{ config('admin.sidebar_icons.'.$icon.'.symbol', config('admin.sidebar_icons.'.$menuItem['icon'].'.symbol')) }}</span>
