#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n;
  scanf("%d", &n);
  char **p = malloc(sizeof(char *) * n);
  if (p == NULL) {
	return 0;
  }
  for (int i = 0; i < n; i++) {
	p[i] = malloc(sizeof(char) * 11);
	scanf("%s", p[i]);
  }
//   for (int i = 0; i < n ; i++) {
// 	printf("%s\n", p[i]);
//   }

  int x;
  char s[14];
  scanf("%d", &x);
  scanf("%s", s);
//   puts(p[x-1]);
  if (strcmp(p[x-1], s) == 0) {
	puts("Yes");
  } else {
	puts("No");
  }
  for (int i = 0; i < n; i++) {
	free(p[i]);
  }
  free(p);
//   if (strcmp(p[x-1], s) == 0) {
// 	puts("Yes");
//   } else {
// 	puts("No");
//   }
  return 0;
}
