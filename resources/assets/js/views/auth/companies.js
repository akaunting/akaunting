/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./../../bootstrap');

import Vue from 'vue';

const app = new Vue({
    el: '#app',

    data: function () {
        return {
            companies: typeof companies !== 'undefined' ? companies : [],
            last_company_id: typeof last_company_id !== 'undefined' ? last_company_id : null,
            search: '',
            message: '',
            message_timer: null,
            saving: false,
        }
    },

    computed: {
        // The companies on the page, all of them unless it is paginated
        found_companies() {
            return this.companies.filter(company => company.search.toLocaleLowerCase().includes(this.search));
        },
    },

    methods: {
        onSearch(event) {
            this.search = event.target.value.trim().toLocaleLowerCase();
        },

        // The last opened one is on top, and it moves into the list while searching
        isListed(company_id) {
            if (! this.search) {
                return company_id !== this.last_company_id;
            }

            return this.found_companies.some(company => company.id === company_id);
        },

        onChangeDefault(event, company_id) {
            if (this.saving) {
                return;
            }

            const is_default = event.currentTarget.getAttribute('aria-pressed') !== 'true';

            const form_data = new FormData();

            form_data.append('default_company_id', is_default ? company_id : '');

            this.saving = true;

            window.axios.post(default_company_url, form_data)
            .then(response => {
                if (response.data.success) {
                    this.setDefault(is_default ? company_id : null);
                }

                this.showMessage(response.data.message || error_message);
            })
            .catch(error => {
                this.showMessage(error_message);
            })
            .finally(() => {
                this.saving = false;
            });
        },

        // The page comes with the classes of the default company, so they are changed on it
        setDefault(company_id) {
            this.$el.querySelectorAll('[data-default]').forEach(button => {
                const is_default = Number(button.dataset.default) === company_id;

                button.setAttribute('aria-pressed', is_default ? 'true' : 'false');

                button.classList.toggle('font-bold', is_default);
                button.classList.toggle('text-green-700', is_default);
                button.classList.toggle('font-medium', ! is_default);
                button.classList.toggle('text-purple', ! is_default);

                button.querySelectorAll('[data-default-on]').forEach(element => element.classList.toggle('hidden', ! is_default));
                button.querySelectorAll('[data-default-off]').forEach(element => element.classList.toggle('hidden', is_default));

                const card = button.closest('[data-card]');

                card.classList.toggle('border-green', is_default);
                card.classList.toggle('border-gray-200', ! is_default);
            });
        },

        showMessage(message) {
            this.message = message;

            clearTimeout(this.message_timer);

            this.message_timer = setTimeout(() => {
                this.message = '';
            }, 5000);
        },
    },
});
