import javax.swing.*;
import java.awt.event.*;

public class BeamLoadCalculator extends JFrame {

    JTextField lengthField, loadField;
    JLabel momentResult, shearResult;

    public BeamLoadCalculator() {
        setTitle("Beam Load Calculator");
        setSize(300, 250);
        setLayout(null);
        setDefaultCloseOperation(EXIT_ON_CLOSE);

        JLabel lengthLabel = new JLabel("Beam Length (m):");
        lengthLabel.setBounds(10, 10, 150, 25);
        add(lengthLabel);

        lengthField = new JTextField();
        lengthField.setBounds(160, 10, 100, 25);
        add(lengthField);

        JLabel loadLabel = new JLabel("Point Load (kN):");
        loadLabel.setBounds(10, 45, 150, 25);
        add(loadLabel);

        loadField = new JTextField();
        loadField.setBounds(160, 45, 100, 25);
        add(loadField);

        JButton calcButton = new JButton("Calculate");
        calcButton.setBounds(80, 80, 120, 30);
        add(calcButton);

        momentResult = new JLabel("BM: ");
        momentResult.setBounds(10, 120, 250, 25);
        add(momentResult);

        shearResult = new JLabel("SF: ");
        shearResult.setBounds(10, 150, 250, 25);
        add(shearResult);

        calcButton.addActionListener(new ActionListener() {
            public void actionPerformed(ActionEvent e) {
                calculateLoad();
            }
        });

        setVisible(true);
    }

    void calculateLoad() {
        try {
            double length = Double.parseDouble(lengthField.getText());
            double load = Double.parseDouble(loadField.getText());

            double bm = (load * length) / 4;  // Max Bending Moment for center load
            double sf = load / 2;             // Max Shear Force

            momentResult.setText("BM: " + bm + " kNm");
            shearResult.setText("SF: " + sf + " kN");
        } catch (Exception ex) {
            momentResult.setText("Invalid input!");
            shearResult.setText("");
        }
    }

    public static void main(String[] args) {
        new BeamLoadCalculator();
    }
}