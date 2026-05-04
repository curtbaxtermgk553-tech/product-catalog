import { customRef } from 'vue';

export function useDebouncedRef(initialValue, delay = 300) {
    let timeout;

    return customRef((track, trigger) => {
        let value = initialValue;

        return {
            get() {
                track();
                return value;
            },
            set(newValue) {
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    value = newValue;
                    trigger();
                }, delay);
            },
        };
    });
}
