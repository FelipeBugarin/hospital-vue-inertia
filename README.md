# 🏥 Hospital Central - Dashboard SPA (Vue 3 + Laravel)

Este é um projeto de **Gestão Hospitalar** desenvolvido com uma arquitetura moderna de **Single Page Application (SPA)**. O foco principal foi demonstrar domínio em **JavaScript Reativo (ES6+)**, integração de APIs e performance de Frontend.

## 🚀 Tecnologias e Stack Técnica

- **Backend:** Laravel 11 (PHP 8.3) atuando como API Provider.
- **Frontend:** Vue.js 3 com **Composition API** (Script Setup).
- **Comunicação:** Inertia.js (Protocolo para SPAs sem a complexidade de APIs manuais).
- **Estilização:** Tailwind CSS (Design responsivo e utilitário).
- **Banco de Dados:** MySQL (Gerenciado via Docker/Sail).
- **Gráficos:** Chart.js + Vue-Chartjs para Business Intelligence em tempo real.
- **Alertas:** SweetAlert2 para UX de alta qualidade.

## 🧠 Funcionalidades de Nível Pleno

- **Reatividade em Tempo Real:** Filtros de busca por nome e status que atualizam a interface e os contadores instantaneamente sem requisições adicionais ao servidor (**Computed Properties**).
- **Dashboard de BI:** Gráfico de pizza (Pie Chart) dinâmico que reflete a saúde do hospital conforme os filtros são aplicados.
- **CRUD Completo sem Refresh:** Criação, edição (via Modal), listagem e exclusão de pacientes utilizando o protocolo Inertia, garantindo que o estado da página seja mantido.
- **Validação Robusta:** Tratamento de erros de formulário tanto no Frontend quanto no Backend com feedback visual imediato.
- **Gerenciamento de Estado:** Uso eficiente de `ref`, `reactive` e `computed` do Vue 3.

## 🛠️ Como rodar o projeto

1. **Clone o repositório:**
   ```bash
   git clone https://github.com/FelipeBugarin/hospital-vue-inertia
