<?php
// Padrões desta LP (versionado). O que for salvo no painel fica em admin/data/config.php.
$json = <<<'JSON'
{
  "site": {
    "name": "ON Solutions Brasil",
    "url": "https://onsolutionsbrasil.com.br/lp/desenvolvimento-de-aplicativos/",
    "lang": "pt-BR",
    "locale": "pt_BR"
  },
  "seo": {
    "title": "Desenvolvimento de Aplicativos | ON Solutions Brasil",
    "description": "Desenvolvimento de aplicativos para iPhone e Android: bonitos, rápidos e conectados à sua operação. Fale com a ON e peça orçamento direto no WhatsApp.",
    "keywords": "desenvolvimento de aplicativos, criar aplicativo, app para empresas, aplicativo android e ios, desenvolvimento de app mobile, empresa de desenvolvimento de aplicativos",
    "author": "ON Solutions Brasil",
    "robots_index": true,
    "robots_follow": true,
    "max_snippet": true,
    "hreflang": true,
    "legal_robots": "noindex,follow",
    "og_title": "Desenvolvimento de Aplicativos | ON Solutions Brasil",
    "og_description": "Desenvolvimento de aplicativos para iPhone e Android: bonitos, rápidos e conectados à sua operação. Fale com a ON e peça orçamento direto no WhatsApp.",
    "og_image": "og-image.png",
    "og_image_alt": "Desenvolvimento de aplicativos | ON Solutions Brasil",
    "og_image_wide": true
  },
  "schema": {
    "enabled": true,
    "org_name": "ON Solutions Brasil",
    "org_url": "https://onsolutionsbrasil.com.br/",
    "org_logo": "",
    "phone": "+55 11 97224-3329",
    "contact_phone": "+55 11 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "country": "BR",
    "service_name": "Desenvolvimento de aplicativos",
    "service_type": "Desenvolvimento de aplicativos mobile",
    "area_served": "Brasil",
    "faq": true
  },
  "contact": {
    "wa_number": "5511972243329",
    "wa_display": "(11) 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "append_origin": true,
    "display_orig": "(11) 97224-3329",
    "email_orig": "contato@onsolutionsbrasil.com.br"
  },
  "smtp": {
    "port": "587",
    "secure": "tls",
    "from_name": "ON Solutions Brasil",
    "from_email": "contato@onsolutionsbrasil.com.br",
    "reply_to": "contato@onsolutionsbrasil.com.br",
    "notify_to": "contato@onsolutionsbrasil.com.br"
  },
  "sitemap": {
    "enabled": true
  },
  "admin": {
    "user": "admin",
    "hash": "$2y$12$ookbNtpqcdz/yvVwDNE8ieSuPfDxKQLVVAzhJ1U7botlpQa.d/qXi"
  }
}
JSON;
return json_decode($json, true);
