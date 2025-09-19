#include <stdio.h>

int main() {
    int bars;
    float length, diameter, total_weight;

    printf("Bar Bending Schedule Calculator\n");
    printf("--------------------------------\n");

    printf("Enter number of bars: ");
    scanf("%d", &bars);

    printf("Enter length of one bar (in meters): ");
    scanf("%f", &length);

    printf("Enter diameter of bar (in mm): ");
    scanf("%f", &diameter);

    // Formula: weight per meter = (D^2)/162
    float weight_per_meter = (diameter * diameter) / 162;

    total_weight = bars * length * weight_per_meter;

    printf("\nTotal Weight of Steel Bars: %.2f kg\n", total_weight);

    return 0;
}
