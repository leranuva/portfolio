import { test } from 'node:test';
import assert from 'node:assert/strict';
import { registerPortfolioProjects } from '../../resources/js/portfolio/projects.js';

function setup() {
    let factory;
    registerPortfolioProjects({ data(name, callback) {
        assert.equal(name, 'portfolioProjects');
        factory = callback;
    } });
    const cards = ['1', '2', '1', ''].map(category => ({ dataset: { projectCategory: category }, hidden: false }));
    const buttons = ['all', '1', '2'].map(filter => ({
        dataset: { filter },
        setAttribute(name, value) { this[name] = value; },
    }));
    const status = { textContent: '' };
    const root = {
        dataset: { count: ':count projects shown', single: '1 project shown', empty: 'No projects' },
        querySelectorAll(selector) { return selector === '[data-project-category]' ? cards : buttons; },
        querySelector() { return status; },
        contains(button) { return buttons.includes(button); },
    };
    const state = { ...factory(), $root: root };
    state.init();
    return { state, cards, buttons, status, root };
}

test('filters and restores cards, including uncategorized projects, with pressed state and status', () => {
    const { state, cards, buttons, status, root } = setup();
    assert.equal(root.dataset.enhanced, 'true');
    assert.equal(status.textContent, '4 projects shown');
    state.filterEvents['@click'].call(state, { target: { closest: () => buttons[1] } });
    assert.deepEqual(cards.map(card => card.hidden), [false, true, false, true]);
    assert.deepEqual(buttons.map(button => button['aria-pressed']), ['false', 'true', 'false']);
    assert.equal(status.textContent, '2 projects shown');
    state.select('2');
    assert.equal(status.textContent, '1 project shown');
    state.select('all');
    assert.ok(cards.every(card => !card.hidden));
    state.select('missing');
    assert.equal(status.textContent, 'No projects');
});
