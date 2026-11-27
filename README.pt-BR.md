# Pet Shop / Laravel

[Read in English](./README.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](./LICENSE) ![Free](https://img.shields.io/badge/price-free-brightgreen)

App de pet shop + veterinária em Laravel 11 + Tailwind: loja com carrinho, agendamento de serviços (banho/tosa/vet), prontuário do pet (consultas, vacinas, alergias), agenda, produtos e estoque, pedidos e dashboard. i18n pt-BR/en/es, PWA, dark mode.

## Destaques

- Loja com carrinho + agendamento de serviços
- Prontuário do pet (consultas, vacinas, alergias)
- Agenda banho/tosa/vet + estoque
- Dashboard: vendas, atendimentos, receita
- i18n pt-BR/en/es, PWA, dark mode

## Telas em destaque

- Loja: Produtos e carrinho
- Prontuário: Consultas e vacinas
- Agenda: Banho, tosa e vet
- Dashboard: Vendas e atendimentos

## Stack

- Laravel 11
- PHP 8.2+
- Blade
- Alpine.js
- Tailwind CSS v4
- ApexCharts
- Vite

## Requisitos

- PHP 8.2 ou mais novo, com Composer
- Node.js 20 ou mais novo, com npm

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Não precisa de banco de dados: os dados de exemplo ficam em classes PHP e o login é simulado por middleware.

Durante o desenvolvimento, use `npm run dev` no lugar de `npm run build` para ter hot reload dos assets.

Conta de demonstração:

- `vet@petshop.com` / `demo123`

## Estrutura do projeto

```
app/
├── Http/  Controllers, Middleware
├── Models/
├── Providers/
├── Support/
resources/  css/, js/, views/
routes/  console.php, web.php
```

## Outras tecnologias

Este template também existe em outras 4 tecnologias, com as mesmas telas e a mesma identidade visual. Todas são gratuitas:

- React 19: https://github.com/danilo62x/petshop-react
- Vue 3: https://github.com/danilo62x/petshop-vue3
- Angular 19: https://github.com/danilo62x/petshop-angular
- HTML estático: https://github.com/danilo62x/petshop-html

Mais templates gratuitos (painéis admin, sistemas por segmento e apps Flutter): https://github.com/danilo62x?tab=repositories

## Licença

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
