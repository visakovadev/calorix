import js from '@eslint/js';
import prettier from 'eslint-config-prettier';
import vue from 'eslint-plugin-vue';

export default [
    js.configs.recommended,
    ...vue.configs['flat/essential'],
    {
        files: ['**/*.{js,vue}'],
        languageOptions: {
            ecmaVersion: 'latest',
            sourceType: 'module',
            globals: {
                defineProps: 'readonly',
                defineEmits: 'readonly',
                defineExpose: 'readonly',
                withDefaults: 'readonly',
                $ref: 'readonly',
                $computed: 'readonly',
                $shallowRef: 'readonly',
                $customRef: 'readonly',
                $toRef: 'readonly',
            },
        },
        rules: {
            'vue/multi-word-component-names': 'off',
            'no-undef': 'off', // Vue compiler macros
            'no-unused-vars': ['error', { 
                argsIgnorePattern: '^_',
                varsIgnorePattern: '^_' 
            }],
        },
    },
    {
        ignores: [
            'vendor/**',
            'node_modules/**',
            'public/**',
            'bootstrap/ssr/**',
            'tailwind.config.js',
            'resources/js/components/ui/**',
            'storage/**',
            'tests/**',
        ],
    },
    prettier,
];
