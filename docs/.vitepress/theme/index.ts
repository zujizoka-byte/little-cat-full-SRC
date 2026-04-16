import DefaultTheme from 'vitepress/theme'
import GuidesHome from './GuidesHome.vue'

export default {
  extends: DefaultTheme,
  enhanceApp({ app }) {
    app.component('GuidesHome', GuidesHome)
  }
}
