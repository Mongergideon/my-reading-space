<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        // Create categories
        $bondingCategory = Category::create([
            'name' => 'Covalent Bonding & Valence Electrons',
            'description' => 'Learn about covalent bonding, valence electrons, and the octet rule'
        ]);

        $electronCategory = Category::create([
            'name' => 'Electron Theory in Organic Chemistry',
            'description' => 'Electron configurations and their role in organic reactions'
        ]);

        $functionalCategory = Category::create([
            'name' => 'Functional Groups & Homologous Series',
            'description' => 'Alcohols, ethers, carbonyl compounds, and more'
        ]);

        $reactionCategory = Category::create([
            'name' => 'Organic Reactions',
            'description' => 'Reaction mechanisms and organic synthesis'
        ]);

        // Bonding & Valence Questions
        Question::create([
            'category_id' => $bondingCategory->id,
            'question_text' => 'How many valence electrons does carbon have?',
            'option_a' => '2',
            'option_b' => '4',
            'option_c' => '6',
            'option_d' => '8',
            'correct_answer' => 'B',
            'explanation' => 'Carbon is in Group IV (14) of the periodic table, which means it has 4 valence electrons. Its electron configuration is 2s² 2p², totaling 4 electrons in the outer shell.',
            'difficulty' => 'easy'
        ]);

        Question::create([
            'category_id' => $bondingCategory->id,
            'question_text' => 'What is the octet rule?',
            'option_a' => 'Atoms want to have 8 electrons in their valence shell',
            'option_b' => 'Atoms want to have 4 electrons in their valence shell',
            'option_c' => 'Atoms want to have 2 electrons in their valence shell',
            'option_d' => 'Atoms want to have 16 electrons in their valence shell',
            'correct_answer' => 'A',
            'explanation' => 'The octet rule states that atoms tend to gain, lose, or share electrons to achieve a stable configuration of 8 electrons in their valence shell (except for hydrogen and helium which need 2).',
            'difficulty' => 'easy'
        ]);

        Question::create([
            'category_id' => $bondingCategory->id,
            'question_text' => 'In a covalent bond, electrons are:',
            'option_a' => 'Transferred completely to one atom',
            'option_b' => 'Shared between two atoms',
            'option_c' => 'Lost to the environment',
            'option_d' => 'Converted into protons',
            'correct_answer' => 'B',
            'explanation' => 'In a covalent bond, electrons are shared between atoms. This is different from ionic bonding where electrons are transferred from one atom to another.',
            'difficulty' => 'easy'
        ]);

        Question::create([
            'category_id' => $bondingCategory->id,
            'question_text' => 'Which element is most likely to form 4 covalent bonds?',
            'option_a' => 'Nitrogen',
            'option_b' => 'Oxygen',
            'option_c' => 'Carbon',
            'option_d' => 'Fluorine',
            'correct_answer' => 'C',
            'explanation' => 'Carbon has 4 valence electrons and needs 4 more to complete its octet. Therefore, it forms 4 covalent bonds in most of its compounds.',
            'difficulty' => 'medium'
        ]);

        Question::create([
            'category_id' => $bondingCategory->id,
            'question_text' => 'What is the Lewis structure of methane (CH₄)?',
            'option_a' => 'Carbon bonded to 4 hydrogen atoms',
            'option_b' => 'Carbon bonded to 2 hydrogen atoms',
            'option_c' => 'Carbon bonded to 3 hydrogen atoms',
            'option_d' => 'Carbon bonded to 6 hydrogen atoms',
            'correct_answer' => 'A',
            'explanation' => 'Methane (CH₄) has a carbon atom at the center bonded to 4 hydrogen atoms. Each C-H bond is a single covalent bond. This tetrahedral structure allows carbon to achieve the octet.',
            'difficulty' => 'easy'
        ]);

        // Electron Theory Questions
        Question::create([
            'category_id' => $electronCategory->id,
            'question_text' => 'What determines the chemical reactivity of an organic molecule?',
            'option_a' => 'The number of atoms',
            'option_b' => 'The distribution of electrons',
            'option_c' => 'The molecular weight',
            'option_d' => 'The color of the molecule',
            'correct_answer' => 'B',
            'explanation' => 'Chemical reactivity is primarily determined by how electrons are distributed in the molecule. Atoms with unequal electron sharing (polarity) and lone pairs are more reactive.',
            'difficulty' => 'medium'
        ]);

        Question::create([
            'category_id' => $electronCategory->id,
            'question_text' => 'Which bond is more polar: C-H or O-H?',
            'option_a' => 'C-H is more polar',
            'option_b' => 'O-H is more polar',
            'option_c' => 'They are equally polar',
            'option_d' => 'Neither bond is polar',
            'correct_answer' => 'B',
            'explanation' => 'O-H is more polar because oxygen is much more electronegative than carbon. Electronegativity difference creates polarity, and the O-H bond has a greater difference.',
            'difficulty' => 'medium'
        ]);

        Question::create([
            'category_id' => $electronCategory->id,
            'question_text' => 'What is electronegativity?',
            'option_a' => 'The ability of an atom to attract electrons',
            'option_b' => 'The ability of an atom to donate electrons',
            'option_c' => 'The number of electrons in an atom',
            'option_d' => 'The charge on an atom',
            'correct_answer' => 'A',
            'explanation' => 'Electronegativity is the ability of an atom to attract shared electrons in a chemical bond. Elements like oxygen and fluorine are highly electronegative.',
            'difficulty' => 'easy'
        ]);

        Question::create([
            'category_id' => $electronCategory->id,
            'question_text' => 'In organic chemistry, what are lone pairs?',
            'option_a' => 'Electrons that are not involved in bonding',
            'option_b' => 'Electrons in single bonds',
            'option_c' => 'Electrons in double bonds',
            'option_d' => 'Electrons in triple bonds',
            'correct_answer' => 'A',
            'explanation' => 'Lone pairs are electrons that belong to a single atom and are not shared with other atoms. They often make atoms more reactive and influence molecular geometry.',
            'difficulty' => 'easy'
        ]);

        // Functional Groups Questions
        Question::create([
            'category_id' => $functionalCategory->id,
            'question_text' => 'What is the functional group in alcohols?',
            'option_a' => '- O -',
            'option_b' => '- O H',
            'option_c' => '= O',
            'option_d' => '≡ N',
            'correct_answer' => 'B',
            'explanation' => 'Alcohols contain the hydroxyl functional group (-OH), which consists of an oxygen atom bonded to a hydrogen atom and attached to a carbon chain.',
            'difficulty' => 'easy'
        ]);

        Question::create([
            'category_id' => $functionalCategory->id,
            'question_text' => 'What is the general formula for a homologous series?',
            'option_a' => 'CₙH₂ₙ',
            'option_b' => 'CₙH₂ₙ₊₂',
            'option_c' => 'Both A and B depending on saturation',
            'option_d' => 'CₙHₙ',
            'correct_answer' => 'C',
            'explanation' => 'Homologous series have a general formula. Alkanes follow CₙH₂ₙ₊₂, alkenes follow CₙH₂ₙ. Each member differs by CH₂ units.',
            'difficulty' => 'medium'
        ]);

        Question::create([
            'category_id' => $functionalCategory->id,
            'question_text' => 'What is the functional group in ethers?',
            'option_a' => 'R - O - R',
            'option_b' => 'R - O H',
            'option_c' => 'R = O',
            'option_d' => 'R - C ≡ C - R',
            'correct_answer' => 'A',
            'explanation' => 'Ethers have an oxygen atom bonded to two carbon atoms (R-O-R). This is different from alcohols which have a hydroxyl group (-OH).',
            'difficulty' => 'easy'
        ]);

        Question::create([
            'category_id' => $functionalCategory->id,
            'question_text' => 'What is the carbonyl functional group?',
            'option_a' => 'C = O',
            'option_b' => 'C ≡ O',
            'option_c' => 'C - O - C',
            'option_d' => 'C - O H',
            'correct_answer' => 'A',
            'explanation' => 'The carbonyl group (C=O) consists of a carbon atom double-bonded to an oxygen atom. Found in aldehydes, ketones, carboxylic acids, and esters.',
            'difficulty' => 'easy'
        ]);

        Question::create([
            'category_id' => $functionalCategory->id,
            'question_text' => 'What is the difference between aldehydes and ketones?',
            'option_a' => 'Aldehydes have C=O at the end of the chain, ketones have it in the middle',
            'option_b' => 'Ketones have C=O at the end of the chain, aldehydes have it in the middle',
            'option_c' => 'There is no difference',
            'option_d' => 'Aldehydes are only aromatic',
            'correct_answer' => 'A',
            'explanation' => 'In aldehydes, the carbonyl group (C=O) is at the end of the carbon chain (terminal). In ketones, the carbonyl group is located within the carbon chain (internal).',
            'difficulty' => 'medium'
        ]);

        // Organic Reactions Questions
        Question::create([
            'category_id' => $reactionCategory->id,
            'question_text' => 'What type of reaction involves the breaking of a double bond?',
            'option_a' => 'Oxidation',
            'option_b' => 'Addition',
            'option_c' => 'Substitution',
            'option_d' => 'Condensation',
            'correct_answer' => 'B',
            'explanation' => 'Addition reactions involve the breaking of a double or triple bond and the addition of atoms or groups to the molecule. Common examples include hydrogenation and hydration.',
            'difficulty' => 'medium'
        ]);

        Question::create([
            'category_id' => $reactionCategory->id,
            'question_text' => 'In a substitution reaction, what is replaced?',
            'option_a' => 'A double bond',
            'option_b' => 'An atom or group of atoms',
            'option_c' => 'An entire molecule',
            'option_d' => 'An electron',
            'correct_answer' => 'B',
            'explanation' => 'In a substitution reaction, one atom or group of atoms (called a leaving group) is replaced by another atom or group. The carbon skeleton remains unchanged.',
            'difficulty' => 'easy'
        ]);

        // Additional Sample Questions (15-20 more for variety)
        $questions = [
            [
                'category_id' => $bondingCategory->id,
                'question_text' => 'How many electrons does nitrogen need to complete its octet?',
                'option_a' => '2',
                'option_b' => '3',
                'option_c' => '4',
                'option_d' => '5',
                'correct_answer' => 'B',
                'explanation' => 'Nitrogen has 5 valence electrons (Group V), so it needs 3 more electrons to achieve 8 and complete its octet.',
                'difficulty' => 'easy'
            ],
            [
                'category_id' => $electronCategory->id,
                'question_text' => 'Which is the most electronegative element?',
                'option_a' => 'Oxygen',
                'option_b' => 'Fluorine',
                'option_c' => 'Chlorine',
                'option_d' => 'Nitrogen',
                'correct_answer' => 'B',
                'explanation' => 'Fluorine is the most electronegative element on the periodic table, with an electronegativity value of 4.0 on the Pauling scale.',
                'difficulty' => 'medium'
            ],
            [
                'category_id' => $functionalCategory->id,
                'question_text' => 'What is the functional group in carboxylic acids?',
                'option_a' => '- COOH',
                'option_b' => '- CHO',
                'option_c' => '- COO -',
                'option_d' => '- COOR',
                'correct_answer' => 'A',
                'explanation' => 'Carboxylic acids contain the carboxyl group (-COOH), which consists of a carbonyl group (C=O) bonded to a hydroxyl group (-OH).',
                'difficulty' => 'easy'
            ],
            [
                'category_id' => $reactionCategory->id,
                'question_text' => 'What does oxidation in organic chemistry refer to?',
                'option_a' => 'Loss of electrons or hydrogen',
                'option_b' => 'Gain of electrons or hydrogen',
                'option_c' => 'Formation of new bonds',
                'option_d' => 'Breaking of all bonds',
                'correct_answer' => 'A',
                'explanation' => 'In organic chemistry, oxidation refers to the loss of electrons or hydrogen, or an increase in the oxidation state of an atom.',
                'difficulty' => 'medium'
            ],
            [
                'category_id' => $bondingCategory->id,
                'question_text' => 'What is a single bond?',
                'option_a' => 'Sharing of 2 electrons between atoms',
                'option_b' => 'Sharing of 4 electrons between atoms',
                'option_c' => 'Sharing of 6 electrons between atoms',
                'option_d' => 'Transfer of electrons',
                'correct_answer' => 'A',
                'explanation' => 'A single bond involves the sharing of 2 electrons (one pair) between two atoms. It is represented as a single line in structural formulas.',
                'difficulty' => 'easy'
            ],
        ];

        foreach ($questions as $q) {
            Question::create($q);
        }
    }
}
