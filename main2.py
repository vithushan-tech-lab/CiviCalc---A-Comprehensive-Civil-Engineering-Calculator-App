from kivy.app import App
from kivy.uix.boxlayout import BoxLayout
from kivy.uix.label import Label
from kivy.uix.textinput import TextInput
from kivy.uix.button import Button

class CiviCalcApp(App):
    def build(self):
        layout = BoxLayout(orientation='vertical', padding=10, spacing=10)

        title = Label(text='Concrete Mix Calculator', font_size=24)
        layout.add_widget(title)

        self.cement_input = TextInput(hint_text='Cement (kg)', input_filter='float')
        self.sand_input = TextInput(hint_text='Sand (kg)', input_filter='float')
        self.agg_input = TextInput(hint_text='Aggregate (kg)', input_filter='float')
        self.water_input = TextInput(hint_text='Water (liters)', input_filter='float')

        layout.add_widget(self.cement_input)
        layout.add_widget(self.sand_input)
        layout.add_widget(self.agg_input)
        layout.add_widget(self.water_input)

        self.result_label = Label(text='Result will appear here', font_size=18)
        layout.add_widget(self.result_label)

        calculate_button = Button(text='Calculate Mix Ratio')
        calculate_button.bind(on_press=self.calculate_mix)
        layout.add_widget(calculate_button)

        return layout

    def calculate_mix(self, instance):
        try:
            cement = float(self.cement_input.text)
            sand = float(self.sand_input.text)
            agg = float(self.agg_input.text)
            water = float(self.water_input.text)

            ratio = f"{cement}:{sand}:{agg}"
            w_c = round(water / cement, 2)

            self.result_label.text = f"Mix Ratio: {ratio}\nWater-Cement Ratio: {w_c}"
        except:
            self.result_label.text = "Please enter valid numbers."

if __name__ == '__main__':
    CiviCalcApp().run()