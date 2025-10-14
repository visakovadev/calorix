// JavaScript типы для Vue компонентов
// Используются для документации и автодополнения

/**
 * @typedef {Object} BreadcrumbItem
 * @property {string} title - Заголовок хлебной крошки
 * @property {string} [href] - Ссылка (опционально)
 */

/**
 * @typedef {Object} User
 * @property {number} id - ID пользователя
 * @property {string} name - Имя пользователя
 * @property {string} email - Email пользователя
 */

/**
 * @typedef {Object} NavItem
 * @property {string} title - Заголовок навигации
 * @property {string} [href] - Ссылка (опционально)
 * @property {NavItem[]} [children] - Дочерние элементы (опционально)
 */

// Экспорт для совместимости с импортами
export const BreadcrumbItem = {};
export const BreadcrumbItemType = {};
export const User = {};
export const NavItem = {};

export default {
    BreadcrumbItem,
    BreadcrumbItemType,
    User,
    NavItem
};