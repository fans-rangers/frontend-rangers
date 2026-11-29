import { reactive } from 'vue';
import { api } from '@/services/api';
import { useAuthStore } from '@/stores/auth';
import { handleApiError } from '@/composables/pageData';

function toFormData(values) {
    const formData = new FormData();
    for (const [key, value] of Object.entries(values)) {
        if (Array.isArray(value)) {
            value.forEach((item) => formData.append(`${key}[]`, item));
        } else if (typeof value === 'boolean') {
            formData.append(key, value ? '1' : '0');
        } else if (value !== null && value !== undefined) {
            formData.append(key, value);
        }
    }
    return formData;
}

export function useForm(initial) {
    const fields = Object.keys(initial);
    const defaults = { ...initial };

    const form = reactive({
        ...initial,
        errors: {},
        processing: false,

        reset(...only) {
            for (const field of only.length ? only : fields) {
                form[field] = defaults[field];
            }
        },

        async post(path, { onSuccess, forceFormData = false } = {}) {
            if (form.processing) return;
            form.processing = true;
            form.errors = {};
            const values = Object.fromEntries(fields.map((field) => [field, form[field]]));
            try {
                const data = forceFormData
                    ? await api.postForm(path, toFormData(values))
                    : await api.post(path, values);
                if (data?.message) useAuthStore().notifySuccess(data.message);
                await onSuccess?.(data);
            } catch (err) {
                form.errors = err?.errors ?? {};
                handleApiError(err);
            } finally {
                form.processing = false;
            }
        },
    });

    return form;
}
