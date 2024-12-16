<?php

    namespace App\Controller;

    use App\Configuration\Table\Action\DeleteAction;
    use App\Configuration\Table\Action\EditAction;
    use App\Configuration\Table\Column\JsonColumn;
    use App\Configuration\Table\Column\TextColumn;
    use App\Configuration\Table\Table;
    use App\Entity\Translation\KleapAppTranslation;
    use App\Entity\User;
    use App\Form\TranslationAddKeyType;
    use App\Form\TranslationType;
    use App\Form\UserType;
    use App\Model\LanguageModel;
    use App\Repository\KleapAppTranslationRepository;
    use App\Repository\UserRepository;
    use App\Security\TranslationVoter;
    use App\Security\UserVoter;
    use App\Services\FileUploader;
    use App\Services\Google\GoogleTranslationService;
    use App\Services\Translation\AppTranslationService;
    use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
    use Symfony\Component\Form\FormInterface;
    use Symfony\Component\HttpFoundation\File\UploadedFile;
    use Symfony\Component\HttpFoundation\Request;
    use Symfony\Component\HttpFoundation\Response;
    use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
    use Symfony\Component\Routing\Annotation\Route;

    #[Route('/{_locale<%app.supported_locales%>}/translation')]
class TranslationController extends AbstractController
{
    public function __construct(
        private readonly KleapAppTranslationRepository $kptRepository,
        private readonly AppTranslationService $appTranslationService
    ) {
    }

    #[Route('/', name: 'app_translation_index')]
    public function index(Request $request, #[MapQueryParameter] int $page = 1): Response
    {
        $table = (new Table())
            ->setContentRepository($this->kptRepository)
            ->setDefaultSortField('language')
            ->setDefaultSortDir('ASC')
            ->setActions([
                new EditAction('fa-solid fa-edit', 'Edit App Translation', 'app_translation_edit', ['id' => 'content.getId()']),
                new DeleteAction(
                    'fa-solid fa-trash-alt',
                    'Delete translation',
                    'app_translation_delete',
                    ['id' => 'content.getId()']
                ),
            ])
            ->setColumns([
                new TextColumn('context', 'table.kleapAppTranslation.context'),
                new TextColumn('language', 'table.kleapAppTranslation.lang'),
                new JsonColumn('translation', 'table.kleapAppTranslation.translation'),
            ])
            ;

        $form = $this->createForm(TranslationAddKeyType::class);
        $form->handleRequest($request);

        return $this->render('translation/index.html.twig', [
            'table' => $table,
            'page'  => $page,
            'form' => $form
        ]);
    }

    #[Route(path: '/add-key', name: 'app_translation_add_key')]
    public function addKey(Request $request): Response
    {
        $translation = new KleapAppTranslation();

        $this->denyAccessUnlessGranted(TranslationVoter::EDIT, $translation);

        $form = $this->createForm(TranslationAddKeyType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $request->get('translation_add_key');
            $context = $data['context'];
            $language = $data['language'];
            $value = $data['value'];
            $key = $data['key'];

            $this->appTranslationService->translateTextToAllLanguage(
                $context,
                $language,
                $key,
                $value
            );

            if ($request->isXmlHttpRequest()) {
                return new Response(null, 204);
            }
            return $this->redirectToRoute('app_translation_index');
        }

        return $this->render('translation/edit.html.twig', [
            'translation' => $translation,
            'form' => $form,
        ]);
    }

    #[Route(path: '/add', name: 'app_translation_add')]
    public function add(Request $request): Response
    {
        $translation = new KleapAppTranslation();

        $this->denyAccessUnlessGranted(TranslationVoter::EDIT, $translation);

        $form = $this->createForm(TranslationType::class, $translation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->appTranslationService->translateTextsToAllLanguage(
                $translation
            );

            if ($request->isXmlHttpRequest()) {
                return new Response(null, 204);
            }
            return $this->redirectToRoute('app_translation_index');
        }

        return $this->render('translation/edit.html.twig', [
            'translation' => $translation,
            'form' => $form,
        ]);
    }

    #[Route(path: '/{id}/edit', name: 'app_translation_edit')]
    public function edit(Request $request, KleapAppTranslation $translation): Response
    {
        $this->denyAccessUnlessGranted(TranslationVoter::EDIT, $translation);

        $form = $this->createForm(TranslationType::class, $translation, [
            'action' => $this->generateUrl('app_translation_edit', [
                'id' => $translation->getId(),
            ]),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->kptRepository->save($translation);

            if ($request->isXmlHttpRequest()) {
                return new Response(null, 204);
            }

            return $this->redirectToRoute('app_translation_index');
        }

        return $this->render('translation/edit.html.twig', [
            'translation' => $translation,
            'form' => $form,
        ]);
    }

    #[Route(path: '/{id}/delete', name: 'app_translation_delete')]
    public function delete(Request $request, KleapAppTranslation $translation): Response
    {
        $this->denyAccessUnlessGranted(TranslationVoter::EDIT, $translation);

        $this->kptRepository->remove($translation);

        if ($request->isXmlHttpRequest()) {
            return new Response(null, 204);
        }

        return $this->redirectToRoute('app_translation_index');
    }
}
